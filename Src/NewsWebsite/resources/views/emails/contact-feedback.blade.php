<!doctype html>
<html lang="vi">
<body style="font-family: Arial, sans-serif; color: #18181b; line-height: 1.6; max-width: 620px; margin: 0 auto; padding: 20px;">
  <h2 style="margin-bottom: 8px; color: #4e8a31;">Góp ý mới gửi về Tòa soạn Huit</h2>
  <p style="margin: 0 0 12px; color: #52525b; font-size: 14px;">Hệ thống vừa tiếp nhận một phản hồi mới từ trang Liên hệ (đồng thời đã lưu trên Web Quản trị).</p>

  <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 14px;">
    <tr>
      <td style="padding: 8px; border: 1px solid #d4d1c7; font-weight: bold; width: 140px;">Người gửi</td>
      <td style="padding: 8px; border: 1px solid #d4d1c7;">{{ $contactMessage->name }}</td>
    </tr>
    <tr>
      <td style="padding: 8px; border: 1px solid #d4d1c7; font-weight: bold;">Email</td>
      <td style="padding: 8px; border: 1px solid #d4d1c7;">{{ $contactMessage->email }}</td>
    </tr>
    <tr>
      <td style="padding: 8px; border: 1px solid #d4d1c7; font-weight: bold;">Tiêu đề</td>
      <td style="padding: 8px; border: 1px solid #d4d1c7;">{{ $contactMessage->subject }}</td>
    </tr>
    <tr>
      <td style="padding: 8px; border: 1px solid #d4d1c7; font-weight: bold;">Nội dung</td>
      <td style="padding: 8px; border: 1px solid #d4d1c7; white-space: pre-line;">{{ $contactMessage->message }}</td>
    </tr>
  </table>

  <p style="font-size: 13px; color: #52525b;">
    Bạn có thể trả lời trực tiếp email này hoặc mở <a href="{{ route('admin.dashboard') }}#messages-section">Hộp thư Quản trị Huit</a>.
  </p>
</body>
</html>
