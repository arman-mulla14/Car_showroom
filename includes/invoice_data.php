<?php
/**
 * Get invoice data for a booking (used by view and download)
 * Returns array or false. Caller must check auth.
 */
function getInvoiceData($pdo, $booking_id) {
    $stmt = $pdo->prepare("
        SELECT b.*, u.full_name as user_name, u.username, u.email, u.phone,
               c.name as car_name, c.brand, c.model, c.year, c.price,
               i.invoice_number, i.total_amount as inv_total
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN cars c ON b.car_id = c.id
        LEFT JOIN invoices i ON i.booking_id = b.id
        WHERE b.id = ?
    ");
    $stmt->execute([$booking_id]);
    return $stmt->fetch();
}
