<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Đặt lại mật khẩu</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background-color: #f4f4f5; margin: 0; padding: 24px; color: #18181b;">
  <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border: 1px solid #e4e4e7; border-radius: 8px; overflow: hidden;">
    <div style="background-color: #111827; color: #ffffff; padding: 20px 28px;">
      <h2 style="margin: 0; font-size: 18px;">{{ config('app.name') }}</h2>
    </div>
    <div style="padding: 28px;">
      <p style="margin-top: 0;">Xin chào <strong>{{ $userName }}</strong>,</p>
      <p>Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn. Nhấn vào nút bên dưới để tạo mật khẩu mới:</p>
      <div style="text-align: center; margin: 28px 0;">
        <a href="{{ $resetUrl }}" style="display: inline-block; background-color: #1d4ed8; color: #ffffff; text-decoration: none; font-weight: bold; padding: 12px 24px; border-radius: 6px;">
          Đặt lại mật khẩu
        </a>
      </div>
      <p style="font-size: 13px; color: #52525b;">Liên kết này sẽ hết hạn sau <strong>{{ $expireMinutes }} phút</strong>. Nếu bạn không yêu cầu đặt lại mật khẩu, hãy bỏ qua email này.</p>
      <hr style="border: none; border-top: 1px solid #e4e4e7; margin: 20px 0;">
      <p style="font-size: 12px; color: #71717a; word-break: break-all;">Nếu nút trên không hoạt động, hãy sao chép đường dẫn sau vào trình duyệt:<br>{{ $resetUrl }}</p>
    </div>
  </div>
</body>
</html>