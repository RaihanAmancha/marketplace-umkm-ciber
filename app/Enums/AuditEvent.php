<?php

declare(strict_types=1);

namespace App\Enums;

enum AuditEvent: string
{
    case Login = 'login';
    case Logout = 'logout';
    case LoginFailed = 'login_failed';
    case Registered = 'registered';
    case PasswordReset = 'password_reset';
    case UmkmRegistered = 'umkm_registered';
    case UmkmApproved = 'umkm_approved';
    case UmkmRejected = 'umkm_rejected';
    case UmkmRevision = 'umkm_revision';
    case ProductCreated = 'product_created';
    case ProductUpdated = 'product_updated';
    case ProductDeleted = 'product_deleted';
    case ProductSubmitted = 'product_submitted';
    case ProductApproved = 'product_approved';
    case ProductRejected = 'product_rejected';
    case ProductRevision = 'product_revision';
    case ProductReceived = 'product_received';
    case ProductPublished = 'product_published';
    case ProductUnpublished = 'product_unpublished';
    case OrderPlaced = 'order_placed';
    case OrderCancelled = 'order_cancelled';
    case OrderShipped = 'order_shipped';
    case OrderCompleted = 'order_completed';
    case PaymentProofUploaded = 'payment_proof_uploaded';
    case PaymentVerified = 'payment_verified';
    case PaymentRejected = 'payment_rejected';
    case StockUpdated = 'stock_updated';
    case StockAdjusted = 'stock_adjusted';
    case IncomingGoodsReceived = 'incoming_goods_received';
    case OutgoingGoodsReleased = 'outgoing_goods_released';
    case ScheduleCreated = 'schedule_created';
    case ScheduleUpdated = 'schedule_updated';
    case ReportExported = 'report_exported';

    public function label(): string
    {
        return match ($this) {
            self::Login => 'Login',
            self::Logout => 'Logout',
            self::LoginFailed => 'Login Gagal',
            self::Registered => 'Registrasi Akun',
            self::PasswordReset => 'Reset Kata Sandi',
            self::UmkmRegistered => 'Registrasi UMKM',
            self::UmkmApproved => 'UMKM Disetujui',
            self::UmkmRejected => 'UMKM Ditolak',
            self::UmkmRevision => 'UMKM Diminta Revisi',
            self::ProductCreated => 'Produk Dibuat',
            self::ProductUpdated => 'Produk Diperbarui',
            self::ProductDeleted => 'Produk Dihapus',
            self::ProductSubmitted => 'Produk Diajukan Verifikasi',
            self::ProductApproved => 'Produk Disetujui',
            self::ProductRejected => 'Produk Ditolak',
            self::ProductRevision => 'Produk Diminta Revisi',
            self::ProductReceived => 'Produk Diterima DC',
            self::ProductPublished => 'Produk Dipublikasikan',
            self::ProductUnpublished => 'Produk Ditarik dari Publikasi',
            self::OrderPlaced => 'Pesanan Dibuat',
            self::OrderCancelled => 'Pesanan Dibatalkan',
            self::OrderShipped => 'Pesanan Dikirim',
            self::OrderCompleted => 'Pesanan Selesai',
            self::PaymentProofUploaded => 'Bukti Pembayaran Diunggah',
            self::PaymentVerified => 'Pembayaran Diverifikasi',
            self::PaymentRejected => 'Pembayaran Ditolak',
            self::StockUpdated => 'Stok Diperbarui',
            self::StockAdjusted => 'Stok Disesuaikan',
            self::IncomingGoodsReceived => 'Barang Masuk Diterima',
            self::OutgoingGoodsReleased => 'Barang Keluar Dirilis',
            self::ScheduleCreated => 'Jadwal Distribusi Dibuat',
            self::ScheduleUpdated => 'Jadwal Distribusi Diperbarui',
            self::ReportExported => 'Laporan Diekspor',
        };
    }
}
