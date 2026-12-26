<?php

return [
    'app_name' => 'Celik Ilmu FinTrack',
    'center_name' => 'Pusat Tuisyen Celik Ilmu MA & Mior',
    'center_address' => 'Taman Desa Jasmin, 71800 Bandar Baru Nilai, Negeri Sembilan',
    'live_myt' => 'Masa Nyata MYT',
    'active_cycle' => 'Kitaran Semasa',

    // Navigasi
    'nav_dashboard' => 'Papan Pemuka',
    'nav_programs' => 'Pakej Program',
    'nav_students' => 'Direktori Murid',
    'nav_invoices' => 'Invois & Bayaran',
    'nav_expenses' => 'Perbelanjaan Operasi',
    'nav_reports' => 'Laporan Kewangan',
    'nav_users' => 'Pengurusan Pengguna',
    'nav_audit_logs' => 'Jejak Audit',
    'nav_profile' => 'Profil & Kad QR',
    'nav_logout' => 'Log Keluar',

    // Auth & Sesi
    'login_title' => 'Log Masuk Portal Kewangan',
    'register_title' => 'Pendaftaran Akaun Ibu Bapa / Penjaga',
    'invalid_credentials' => 'Alamat e-mel atau kata laluan tidak tepat.',
    'account_disabled' => 'Akaun ini telah dinyahaktifkan. Sila hubungi pentadbiran pusat tuisyen.',
    'unauthorized_access' => 'Anda tidak mempunyai kebenaran untuk mengakses halaman tersebut.',
    'welcome_back' => 'Selamat kembali, :name.',
    'register_success' => 'Akaun penjaga berjaya didaftarkan. Selamat datang ke Celik Ilmu FinTrack.',
    'logout_success' => 'Anda telah berjaya log keluar.',
    'password_updated' => 'Kata laluan akaun berjaya dikemas kini.',

    // Pengguna
    'user_created' => 'Akaun pengguna baharu berjaya ditambah.',
    'user_updated' => 'Maklumat pengguna berjaya dikemas kini.',
    'user_status_toggled' => 'Status akaun telah ditukar kepada :status.',
    'user_deleted' => 'Akaun pengguna telah dipadam.',
    'cannot_disable_self' => 'Anda tidak boleh menyahaktifkan akaun anda sendiri.',
    'cannot_delete_self' => 'Anda tidak boleh memadam akaun yang sedang log masuk.',
    'user_has_financial_records' => 'Akaun ini mempunyai rekod transaksi kewangan. Sila gunakan fungsi Nyahaktif (Disable) bagi mengekalkan integriti audit.',

    // Modul CRUD (Pakej, Murid, Invois, Bayaran & Perbelanjaan)
    'program_created' => 'Pakej program baharu berjaya disimpan.',
    'program_updated' => 'Pakej program berjaya dikemas kini.',
    'program_deleted' => 'Pakej program berjaya dipadam.',
    'program_in_use' => 'Pakej ini sedang digunakan oleh murid berdaftar dan tidak boleh dipadam.',

    'student_created' => 'Rekod murid baharu berjaya didaftarkan.',
    'student_updated' => 'Maklumat murid berjaya dikemas kini.',
    'student_archived' => 'Rekod murid telah dipindahkan ke arkib (Soft Delete).',
    'student_restored' => 'Rekod murid berjaya dipulihkan semula daripada arkib.',

    'invoice_created' => 'Invois yuran murid berjaya dijana.',
    'invoice_bulk_generated' => 'Sebanyak :count invois bulanan baharu berjaya dijana bagi kitaran :month.',
    'invoice_bulk_none' => 'Semua murid aktif telah mempunyai rekod invois bagi kitaran :month.',
    'invoice_duplicate_month' => 'Murid ini sudah mempunyai rekod invois bagi bulan pengebilan tersebut.',
    'invoice_already_paid' => 'Invois ini telah pun dijelaskan sepenuhnya.',
    'invoice_updated' => 'Butiran invois berjaya dikemas kini.',
    'invoice_archived' => 'Invois telah dipindahkan ke arkib (Soft Delete).',
    'invoice_restored' => 'Invois berjaya dipulihkan semula daripada arkib.',

    'payment_submitted' => 'Bukti bayaran telah dihantar dan sedang menunggu pengesahan pentadbir.',
    'payment_pending_exists' => 'Terdapat bukti bayaran yang masih menunggu semakan pentadbir bagi invois ini.',
    'payment_approved' => 'Bayaran telah diluluskan. Resit rasmi PDF kini sedia dimuat turun.',
    'payment_rejected' => 'Bukti bayaran telah ditolak. Penjaga boleh memuat naik semula bukti baharu.',
    'receipt_locked_until_approved' => 'Resit rasmi PDF hanya boleh dimuat turun selepas bayaran diluluskan oleh pentadbir.',

    'expense_created' => 'Rekod perbelanjaan operasi berjaya disimpan.',
    'expense_updated' => 'Rekod perbelanjaan operasi berjaya dikemas kini.',
    'expense_archived' => 'Rekod perbelanjaan telah diarkibkan (Soft Delete).',
    'expense_restored' => 'Rekod perbelanjaan berjaya dipulihkan daripada arkib.',
    'category_created' => 'Kotak kategori bajet baharu berjaya ditambah.',
    'category_updated' => 'Kotak kategori bajet berjaya dikemas kini.',
    'category_deleted' => 'Kotak kategori ":name" telah berjaya dibuang.',
    'category_in_use' => 'Kategori ":name" mempunyai :count rekod perbelanjaan aktif. Sila pilih kategori baharu atau sahkan pemadaman.',
    'category_reassign_invalid' => 'Sila pilih kategori sasaran yang sah untuk memindahkan rekod perbelanjaan.',
];
