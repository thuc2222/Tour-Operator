<!DOCTYPE html>
<html>
<head>
    <title>Booking Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">
    <h2>Xin chào {{ $booking->customer->full_name }},</h2>
    
    <p>Cảm ơn bạn đã đặt tour tại <strong>Tour Operator</strong>. Đơn hàng của bạn đã được xác nhận thành công!</p>
    
    <h3>Thông tin chuyến đi:</h3>
    <ul>
        <li><strong>Tour:</strong> {{ $booking->tourDate->tourProgram->name }}</li>
        <li><strong>Mã đơn hàng:</strong> {{ $booking->booking_code }}</li>
        <li><strong>Ngày khởi hành:</strong> {{ $booking->tourDate->start_date->format('d/m/Y') }}</li>
        <li><strong>Số lượng khách:</strong> {{ $booking->number_of_guests }}</li>
        <li><strong>Tổng tiền:</strong> {{ number_format($booking->total_price) }} VND</li>
    </ul>

    <p>Vui lòng có mặt tại điểm tập trung đúng giờ. Nếu có thắc mắc, xin vui lòng liên hệ hotline 1900 1234.</p>
    
    <p>Trân trọng,<br>
    Đội ngũ Tour Operator</p>
</body>
</html>