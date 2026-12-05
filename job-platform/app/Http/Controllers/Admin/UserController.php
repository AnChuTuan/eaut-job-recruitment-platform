<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\User;
use App\Services\WebNotificationMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Main Flow 1-4: Hiển thị danh sách tài khoản người dùng với Tìm kiếm, Lọc và Phân trang.
     * Masked data mặc định theo Special Requirement (Data Privacy).
     */
    public function index(Request $request): View
    {
        $query = User::query();

        // Tìm kiếm theo từ khóa (tên, email, phone)
        $rawSearch = $request->input('search');
        $search = is_scalar($rawSearch) ? trim((string) $rawSearch) : '';
        if ($search !== '') {
            $escapedSearch = addcslashes($search, '%_\\');
            $query->where(function ($q) use ($escapedSearch) {
                $q->where('name', 'like', "%{$escapedSearch}%")
                    ->orWhere('email', 'like', "%{$escapedSearch}%")
                    ->orWhere('phone', 'like', "%{$escapedSearch}%");
            });
        }

        // Lọc theo Role
        $rawRole = $request->input('role');
        $currentRole = is_scalar($rawRole) && in_array((string) $rawRole, ['candidate', 'employer', 'admin'], true)
            ? (string) $rawRole
            : '';
        if ($currentRole !== '') {
            $query->where('role', $currentRole);
        }

        // Lọc theo Status
        $rawStatus = $request->input('status');
        $currentStatus = is_scalar($rawStatus) && in_array((string) $rawStatus, ['active', 'suspended', 'banned'], true)
            ? (string) $rawStatus
            : '';
        if ($currentStatus !== '') {
            $query->where('account_status', $currentStatus);
        }

        // Sắp xếp danh sách (mặc định: mới nhất theo ID giảm dần)
        $sortMap = [
            'id_desc' => ['id', 'desc'],
            'id_asc' => ['id', 'asc'],
            'name_asc' => ['name', 'asc'],
            'name_desc' => ['name', 'desc'],
        ];
        $rawSort = $request->input('sort');
        $currentSort = is_scalar($rawSort) && array_key_exists((string) $rawSort, $sortMap)
            ? (string) $rawSort
            : 'id_desc';
        [$sortColumn, $sortDirection] = $sortMap[$currentSort];

        $query->orderBy($sortColumn, $sortDirection);
        if ($sortColumn !== 'id') {
            $query->orderBy('id', 'asc');
        }

        $users = $query->paginate(10)
            ->withQueryString();

        $currentSearch = $search;
        $sort = $currentSort;

        if ($request->ajax()) {
            return view('admin.users._table', compact(
                'users',
                'currentSearch',
                'currentRole',
                'currentStatus',
                'currentSort'
            ));
        }

        $statRow = User::selectRaw(
            'COUNT(*) as total, '
            ."SUM(CASE WHEN role = 'candidate' THEN 1 ELSE 0 END) as candidate, "
            ."SUM(CASE WHEN role = 'employer' THEN 1 ELSE 0 END) as employer, "
            ."SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admin, "
            ."SUM(CASE WHEN account_status = 'suspended' THEN 1 ELSE 0 END) as suspended, "
            ."SUM(CASE WHEN account_status = 'banned' THEN 1 ELSE 0 END) as banned"
        )->first();

        $stats = [
            'total' => (int) ($statRow->total ?? 0),
            'candidate' => (int) ($statRow->candidate ?? 0),
            'employer' => (int) ($statRow->employer ?? 0),
            'admin' => (int) ($statRow->admin ?? 0),
            'suspended' => (int) ($statRow->suspended ?? 0),
            'banned' => (int) ($statRow->banned ?? 0),
        ];

        return view('admin.users.index', compact(
            'users',
            'stats',
            'sort',
            'currentSearch',
            'currentRole',
            'currentStatus',
            'currentSort'
        ));
    }

    /**
     * Main Flow 5-6: Xem chi tiết tài khoản kèm hồ sơ cá nhân và lịch sử Audit Logs.
     */
    public function show(User $user): View
    {
        $user->load([
            'candidateProfile',
            'company.jobs',
            'auditLogsReceived.admin',
            'notifications',
        ]);

        if ($user->isCandidate()) {
            $user->loadCount('applications');
        }

        return view('admin.users.show', compact('user'));
    }

    /**
     * Alternative Flow A1: Moderate Account (Warn, Suspend, Ban, Reactivate)
     * Thỏa mãn Security & Session Control: Hủy toàn bộ Refresh Token/Session khi Suspend/Ban.
     */
    public function moderate(Request $request, User $user, WebNotificationMailer $mailer): RedirectResponse
    {
        $validated = $request->validate([
            'action' => 'required|in:warn,suspend,ban,reactivate',
            'reason' => 'nullable|string|max:1000',
            'duration' => ['nullable', 'string', Rule::in(['3_days', '7_days', '14_days', '30_days', 'indefinite'])],
        ]);

        $action = $validated['action'];
        $rawReason = trim((string) ($validated['reason'] ?? ''));
        $reason = $rawReason !== '' ? $rawReason : 'Thao tác kiểm duyệt bởi Quản trị viên.';
        $duration = $validated['duration'] ?? '7_days';
        $currentAdmin = $request->user();
        abort_unless($currentAdmin && $currentAdmin->isAdmin(), 403);

        // Exception Handling A5.7: Chặn thao tác với tài khoản có đặc quyền ngang hoặc cao hơn
        if ($user->isAdmin()) {
            return back()->with('error', 'Không được phép thực hiện kiểm duyệt trên tài khoản Quản trị viên (đặc quyền ngang hoặc cao hơn).');
        }

        if ($user->id === $currentAdmin->id) {
            return back()->with('error', 'Bạn không thể tự thực hiện kiểm duyệt trên tài khoản của chính mình.');
        }

        switch ($action) {
            case 'warn':
                $notification = DB::transaction(function () use ($currentAdmin, $user, $reason): Notification {
                    AuditLog::create([
                        'admin_id' => $currentAdmin->id,
                        'target_type' => 'User',
                        'target_id' => $user->id,
                        'action' => 'warn',
                        'reason' => $reason,
                    ]);

                    return Notification::create([
                        'user_id' => $user->id,
                        'title' => 'Cảnh báo vi phạm từ Quản trị viên',
                        'message' => $reason,
                    ]);
                });
                $mailer->send($notification);

                return back()->with('success', "Đã ghi nhận cảnh báo và gửi thông báo vi phạm tới tài khoản {$user->name}.");

            case 'suspend':
                $durationMap = [
                    '3_days' => '3 ngày',
                    '7_days' => '7 ngày',
                    '14_days' => '14 ngày',
                    '30_days' => '30 ngày',
                    'indefinite' => 'cho đến khi có thông báo mới',
                ];
                $durationText = $durationMap[$duration] ?? $duration;

                $notification = DB::transaction(function () use ($currentAdmin, $user, $durationText, $reason): Notification {
                    $user->account_status = 'suspended';
                    $user->setRememberToken(Str::random(60));
                    $user->save();

                    // Security & Session Control: Hủy toàn bộ phiên đăng nhập của người dùng ngay lập tức
                    DB::table('sessions')->where('user_id', $user->id)->delete();

                    AuditLog::create([
                        'admin_id' => $currentAdmin->id,
                        'target_type' => 'User',
                        'target_id' => $user->id,
                        'action' => 'suspend',
                        'reason' => "[Thời hạn: {$durationText}] {$reason}",
                    ]);

                    return Notification::create([
                        'user_id' => $user->id,
                        'title' => 'Tài khoản của bạn đã bị tạm khóa',
                        'message' => "Tài khoản của bạn bị tạm khóa trong thời hạn: {$durationText}. Lý do: {$reason}",
                    ]);
                });
                $mailer->send($notification);

                return back()->with('success', "Đã tạm khóa tài khoản {$user->name} ({$durationText}) và vô hiệu hóa toàn bộ phiên đăng nhập.");

            case 'ban':
                $notification = DB::transaction(function () use ($currentAdmin, $user, $reason): Notification {
                    $user->account_status = 'banned';
                    $user->setRememberToken(Str::random(60));
                    $user->save();

                    // Hủy toàn bộ phiên đăng nhập
                    DB::table('sessions')->where('user_id', $user->id)->delete();

                    AuditLog::create([
                        'admin_id' => $currentAdmin->id,
                        'target_type' => 'User',
                        'target_id' => $user->id,
                        'action' => 'ban',
                        'reason' => $reason,
                    ]);

                    return Notification::create([
                        'user_id' => $user->id,
                        'title' => 'Tài khoản của bạn đã bị cấm vĩnh viễn',
                        'message' => "Lý do: {$reason}. Vui lòng liên hệ hỗ trợ nếu cần khiếu nại.",
                    ]);
                });
                $mailer->send($notification);

                return back()->with('success', "Đã cấm vĩnh viễn tài khoản {$user->name} và tước quyền truy cập hệ thống.");

            case 'reactivate':
                $reactivateReason = $rawReason !== '' ? $rawReason : 'Khôi phục trạng thái hoạt động bình thường.';

                $notification = DB::transaction(function () use ($currentAdmin, $user, $reactivateReason): Notification {
                    $user->account_status = 'active';
                    $user->save();

                    AuditLog::create([
                        'admin_id' => $currentAdmin->id,
                        'target_type' => 'User',
                        'target_id' => $user->id,
                        'action' => 'reactivate',
                        'reason' => $reactivateReason,
                    ]);

                    return Notification::create([
                        'user_id' => $user->id,
                        'title' => 'Tài khoản đã được mở khóa',
                        'message' => 'Tài khoản của bạn đã được quản trị viên khôi phục trạng thái hoạt động bình thường.',
                    ]);
                });
                $mailer->send($notification);

                return back()->with('success', "Đã kích hoạt lại tài khoản {$user->name} thành công.");
        }

        return back()->with('info', 'Không có hành động nào được thực hiện.');
    }

    /**
     * Sinh mã Support Ticket nội bộ duy nhất cho các thao tác khôi phục tài khoản.
     */
    private function generateSupportTicketId(): string
    {
        return 'TK-'.now()->format('ymd').'-'.strtoupper(Str::random(6));
    }

    /**
     * Alternative Flow A2: Send Password Reset Link (Hỗ trợ khôi phục mật khẩu).
     * Hệ thống tự sinh mã Support Ticket nội bộ và token đơn kỳ an toàn.
     */
    public function sendPasswordResetLink(Request $request, User $user): RedirectResponse
    {
        $currentAdmin = $request->user();
        abort_unless($currentAdmin && $currentAdmin->isAdmin(), 403);

        if ($user->isAdmin()) {
            return back()->with('error', 'Không được phép thực hiện khôi phục tài khoản của Quản trị viên.');
        }

        $ticketId = $this->generateSupportTicketId();

        // Tạo token đặt lại mật khẩu an toàn (Single-use token)
        $token = Password::broker()->createToken($user);
        $user->sendPasswordResetNotification($token);

        // Ghi Audit Log bất biến
        AuditLog::create([
            'admin_id' => $currentAdmin->id,
            'target_type' => 'User',
            'target_id' => $user->id,
            'action' => 'send_password_reset',
            'reason' => "[Support Ticket: {$ticketId}] Tạo token bảo mật đơn kỳ và gửi link đặt lại mật khẩu tới email đăng ký: {$user->email}.",
        ]);

        return back()->with('success', "Đã tạo token bảo mật và gửi link đặt lại mật khẩu tới {$user->email} (Mã hỗ trợ: {$ticketId}).");
    }

    /**
     * Alternative Flow A4: Update Login Email (Cập nhật email đăng nhập theo hỗ trợ người dùng).
     * Hệ thống tự sinh mã Support Ticket nội bộ, kiểm tra trùng email và ghi Audit Log.
     */
    public function updateLoginEmail(Request $request, User $user): RedirectResponse
    {
        if (is_scalar($request->input('new_email'))) {
            $request->merge([
                'new_email' => strtolower(trim((string) $request->input('new_email'))),
            ]);
        }

        $validated = $request->validate([
            'new_email' => 'required|email|max:150|unique:users,email',
            'reason' => 'required|string|min:5|max:1000',
        ], [
            'new_email.required' => 'Vui lòng nhập địa chỉ email mới.',
            'new_email.email' => 'Địa chỉ email mới không đúng định dạng.',
            'new_email.max' => 'Địa chỉ email mới không được vượt quá 150 ký tự.',
            'new_email.unique' => 'Địa chỉ email này đã được sử dụng bởi một tài khoản khác trong hệ thống.',
            'reason.required' => 'Vui lòng cung cấp lý do cập nhật email đăng nhập.',
            'reason.min' => 'Lý do cập nhật email phải có ít nhất 5 ký tự.',
        ]);

        if ($user->isAdmin()) {
            return back()->with('error', 'Không được phép thay đổi email của Quản trị viên khác.');
        }

        $ticketId = $this->generateSupportTicketId();
        $oldEmail = $user->email;
        $newEmail = $validated['new_email'];

        if ($newEmail === strtolower($oldEmail)) {
            return back()->with('error', 'Email mới phải khác với email hiện tại của người dùng.');
        }

        $currentAdmin = $request->user();
        abort_unless($currentAdmin && $currentAdmin->isAdmin(), 403);

        DB::transaction(function () use ($user, $currentAdmin, $ticketId, $oldEmail, $newEmail, $validated): void {
            $user->email = $newEmail;
            $user->setRememberToken(Str::random(60));
            $user->save();

            // Hủy phiên đăng nhập cũ để người dùng đăng nhập bằng email mới
            DB::table('sessions')->where('user_id', $user->id)->delete();

            // Ghi Audit Log bất biến
            AuditLog::create([
                'admin_id' => $currentAdmin->id,
                'target_type' => 'User',
                'target_id' => $user->id,
                'action' => 'update_login_email',
                'reason' => "[Support Ticket: {$ticketId}] Cập nhật email đăng nhập từ [{$oldEmail}] thành [{$newEmail}]. Lý do: {$validated['reason']}",
            ]);
        });

        return back()->with('success', "Đã cập nhật email đăng nhập từ [{$oldEmail}] sang [{$newEmail}] thành công (Mã hỗ trợ: {$ticketId}).");
    }
}
