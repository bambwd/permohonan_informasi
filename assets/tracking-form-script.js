// [AWAL FILE tracking-form-script.js] - Pastikan ini ada di awal file
/**
 * Form Tracking System JavaScript
 * Script untuk interaksi form dan halaman tracking (front-end)
 */

jQuery(document).ready(function($) {
    // Cek jika ada form tracking di halaman
    if ($('.tracking-form').length > 0) {
        // Validasi form sebelum submit (SESUAIKAN DENGAN FIELD BARU)
        $('.tracking-form').on('submit', function(e) {
            var name = $('#name').val();
            var applicantType = $('input[name="applicant_type"]:checked').val();
            var identityNumber = $('#identity_number').val();
            var address = $('#address').val();
            var occupation = $('#occupation').val();
            var phone = $('#phone').val();
            var email = $('#email').val();
            var detailedInformation = $('#detailed_information_needed').val();
            var purposeOfInformation = $('#purpose_of_information').val();
            var howToObtain = $('input[name="how_to_obtain_information[]"]:checked').length;
            
            var getCopy = $('input[name="get_copy"]:checked').val();
            var copyType = $('input[name="copy_type"]:checked').val();
            var copyDeliveryMethod = $('#copy_delivery_method').val();

            var isValid = true;
            var errorMessage = '';
            
            // Reset error styles
            $('.form-group').removeClass('has-error');
            $('.custom-error-message-js').remove(); // Hapus pesan error JS sebelumnya

            function addError(fieldId, message) {
                $('#' + fieldId).parent().addClass('has-error');
                if (!$('#' + fieldId).parent().find('.custom-error-message-js').length) {
                    $('#' + fieldId).parent().append('<p class="custom-error-message-js" style="color:red;">' + message + '</p>');
                }
                isValid = false;
            }
            function addRadioCheckboxError(fieldName, message) {
                 var $fieldGroup = $('input[name="' + fieldName + '"]').closest('.form-group');
                 if (!$fieldGroup.find('.custom-error-message-js').length) {
                    $fieldGroup.append('<p class="custom-error-message-js" style="color:red;">' + message + '</p>');
                 }
                 $fieldGroup.addClass('has-error');
                 isValid = false;
            }


            // Validasi Nama Pemohon
            if (name.trim() === '') {
                addError('name', 'Nama Pemohon harus diisi.');
            }
            
            // Validasi Jenis Pemohon
            if (typeof applicantType === 'undefined') {
                addRadioCheckboxError('applicant_type', 'Jenis Pemohon harus dipilih.');
            }

            // Validasi Nomor Identitas
            if (identityNumber.trim() === '') {
                addError('identity_number', 'Nomor Identitas harus diisi.');
            }
            
            // Validasi Alamat
            if (address.trim() === '') {
                addError('address', 'Alamat harus diisi.');
            }

            // Validasi Pekerjaan
            if (occupation.trim() === '') {
                addError('occupation', 'Pekerjaan harus diisi.');
            }

            // Validasi Email
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                addError('email', 'Email tidak valid.');
            }
            
            // Validasi Telepon
            var phoneRegex = /^[0-9\+\-\s()]+$/; // Regex lebih fleksibel untuk telepon
            if (!phoneRegex.test(phone) || phone.trim() === '') {
                addError('phone', 'Nomor telepon tidak valid.');
            }
            
            // Validasi Rincian Informasi
            if (detailedInformation.trim() === '') {
                addError('detailed_information_needed', 'Rincian Informasi harus diisi.');
            }

            // Validasi Tujuan Permohonan
            if (purposeOfInformation.trim() === '') {
                addError('purpose_of_information', 'Tujuan Permohonan harus diisi.');
            }

            // Validasi Cara Memperoleh Informasi (double check, validasi utama ada di inline script render_form)
            if (howToObtain === 0) {
                 addRadioCheckboxError('how_to_obtain_information[]', 'Cara Memperoleh Informasi harus dipilih minimal satu.');
            }

            // Validasi Opsi Salinan jika "Ya" dipilih
            if (getCopy === 'Ya') {
                if (typeof copyType === 'undefined') {
                    addRadioCheckboxError('copy_type','Jenis Salinan harus dipilih.');
                }
                if (copyDeliveryMethod.trim() === '') {
                     addError('copy_delivery_method','Cara Mendapatkan Salinan harus dipilih.');
                }
            }
            
            if (!isValid) {
                e.preventDefault();
                if ($('.has-error').length > 0) {
                    $('html, body').animate({
                        scrollTop: $('.has-error').first().offset().top - 100 // Adjust offset as needed
                    }, 500);
                }
            }
        });
    }
    
    // Validasi untuk form keberatan
    if ($('.objection-form').length > 0) {
        $('.objection-form').on('submit', function(e) {
            var isValid = true;
            // Reset error messages
            $(this).find('.custom-error-message-js').remove();
            $(this).find('.form-group.has-error').removeClass('has-error');

            function addObjectionError(fieldId, message) {
                var $field = $('#' + fieldId);
                var $formGroup = $field.closest('.form-group');
                $formGroup.addClass('has-error');
                if (!$formGroup.find('.custom-error-message-js').length) {
                    $formGroup.append('<p class="custom-error-message-js" style="color:red;">' + message + '</p>');
                }
                isValid = false;
            }
            function addRadioObjectionError(fieldName, message) {
                var $fieldGroup = $('input[name="' + fieldName + '"]').closest('.form-group');
                $fieldGroup.addClass('has-error');
                if (!$fieldGroup.find('.custom-error-message-js').length) {
                    $fieldGroup.append('<p class="custom-error-message-js" style="color:red;">' + message + '</p>');
                }
                isValid = false;
            }

            // Validasi No Permohonan Informasi Awal
            if ($('#original_tracking_code').val().trim() === '') {
                addObjectionError('original_tracking_code', 'No Permohonan Informasi awal harus diisi.');
            }
            // Validasi Tujuan Penggunaan Informasi
            if ($('#obj_purpose_of_information_use').val().trim() === '') {
                addObjectionError('obj_purpose_of_information_use', 'Tujuan Penggunaan Informasi harus diisi.');
            }
            // Validasi Nama Pemohon Keberatan
            if ($('#obj_applicant_name').val().trim() === '') {
                addObjectionError('obj_applicant_name', 'Nama Pemohon Keberatan harus diisi.');
            }
            // Validasi Alamat Pemohon Keberatan
            if ($('#obj_applicant_address').val().trim() === '') {
                addObjectionError('obj_applicant_address', 'Alamat Pemohon Keberatan harus diisi.');
            }
            // Validasi Pekerjaan Pemohon Keberatan
            if ($('#obj_applicant_occupation').val().trim() === '') {
                addObjectionError('obj_applicant_occupation', 'Pekerjaan Pemohon Keberatan harus diisi.');
            }
            // Validasi No. Telepon Pemohon Keberatan
            var phoneRegexObjection = /^[0-9\+\-\s()]+$/;
            if (!phoneRegexObjection.test($('#obj_applicant_phone').val()) || $('#obj_applicant_phone').val().trim() === '') {
                addObjectionError('obj_applicant_phone', 'No. Telepon Pemohon Keberatan tidak valid.');
            }
            // Validasi Kasus Posisi
            if ($('#case_summary').val().trim() === '') {
                addObjectionError('case_summary', 'Kasus Posisi harus diisi.');
            }
            // Validasi Alasan Keberatan
            if ($('input[name="objection_reason"]:checked').length === 0) {
                addRadioObjectionError('objection_reason', 'Alasan Pengajuan Keberatan harus dipilih.');
            }

            if (!isValid) {
                e.preventDefault();
                if ($('.has-error').length > 0) {
                    $('html, body').animate({
                        scrollTop: $('.has-error').first().offset().top - 100
                    }, 500);
                }
            }
        });
    }

    /*
    // Cek jika ada form tracking di halaman
    if ($('.tracking-check-form').length > 0) {
        // Validasi kode tracking sebelum submit
        $('form', '.tracking-check-form').on('submit', function(e) {
            var trackingCode = $('#tracking_code').val();
            
            // Validasi format kode tracking (TRK-XXXXXXXX atau OBJ-XXXXXXXX)
            var trackingRegex = /^(TRK|OBJ)-[A-Z0-9]{8}$/; // Disesuaikan untuk menerima OBJ juga jika diperlukan oleh halaman status yang sama
            
            if (!trackingRegex.test(trackingCode)) {
                e.preventDefault();
                // Hapus alert lama jika ada, atau tambahkan pesan inline
                var $trackingCodeField = $('#tracking_code');
                $trackingCodeField.closest('.form-group').find('.custom-error-message-js').remove(); // Hapus error lama
                $trackingCodeField.closest('.form-group').addClass('has-error');
                $trackingCodeField.closest('.form-group').append('<p class="custom-error-message-js" style="color:red;">Kode pelacakan tidak valid. Format: TRK-XXXXXXXX atau OBJ-XXXXXXXX.</p>');
                // alert('Kode pelacakan tidak valid. Format yang benar: TRK-XXXXXXXX (cth: TRK-AB12CD34) atau OBJ-XXXXXXXX'); // Opsional: bisa diganti pesan inline
            } else {
                 $('#tracking_code').closest('.form-group').removeClass('has-error');
                 $('#tracking_code').closest('.form-group').find('.custom-error-message-js').remove();
            }
        });
    }
    */

    // Cek jika ada form tracking di halaman (untuk cek status TRK atau OBJ)
if ($('.tracking-check-form').length > 0) {
    // Validasi kode tracking sebelum submit
    $('form', '.tracking-check-form').on('submit', function(e) {
        var $currentForm = $(this); // Form yang sedang disubmit
        // Cari input text pertama di dalam form ini yang namanya tracking_code atau objection_tracking_code
        var $trackingCodeField = $currentForm.find('input[name="tracking_code"], input[name="objection_tracking_code"]').first();
        var trackingCode = '';

        if ($trackingCodeField.length > 0) {
            trackingCode = $trackingCodeField.val();
        } else {
            // Fallback jika tidak ada input dengan nama tersebut, ambil input text pertama
            // Ini seharusnya tidak terjadi jika form HTML benar
            $trackingCodeField = $currentForm.find('input[type="text"]').first();
            if ($trackingCodeField.length > 0) {
                 trackingCode = $trackingCodeField.val();
            }
        }
        
        // Validasi format kode tracking (TRK-XXXXXXXX atau OBJ-XXXXXXXX)
        var trackingRegex = /^(TRK|OBJ)-[A-Z0-9]{8}$/;
        
        var $fieldGroup = $trackingCodeField.closest('.form-group');
        
        // Hapus pesan error JS sebelumnya dari grup field ini
        if ($fieldGroup.length > 0) {
            $fieldGroup.removeClass('has-error');
            $fieldGroup.find('.custom-error-message-js').remove();
        } else {
            // Hapus pesan error global jika field group tidak ditemukan
            $currentForm.find('.custom-error-message-js.global-error').remove();
        }

        if (!trackingRegex.test(trackingCode)) {
            e.preventDefault(); // Hentikan submit jika tidak valid
            var errorMessage = 'Kode pelacakan tidak valid. Format: TRK-XXXXXXXX atau OBJ-XXXXXXXX.';
            if ($fieldGroup.length > 0) {
                $fieldGroup.addClass('has-error');
                $fieldGroup.append('<p class="custom-error-message-js" style="color:red;">' + errorMessage + '</p>');
            } else {
                 // Jika tidak ada .form-group, tampilkan error di atas form
                $currentForm.prepend('<p class="custom-error-message-js global-error" style="color:red;">' + errorMessage + '</p>');
            }
        }
        // Jika valid, form akan tersubmit secara normal (tidak ada e.preventDefault())
    });
}

    // Tampilkan kode tracking dalam format yang mudah disalin
    if ($('.tracking-success-message').length > 0) {
        var trackingCodeSuccess = $('.tracking-success-message strong').text();
        
        // Tambahkan tombol salin kode jika belum ada (untuk menghindari duplikasi jika script dijalankan ulang)
        if ($('.tracking-success-message .copy-code-button').length === 0) {
            $('.tracking-success-message').append(
                '<div class="copy-code-container">' +
                '<button type="button" class="copy-code-button" data-code="' + trackingCodeSuccess + '">Salin Kode</button>' +
                '</div>'
            );
        }
        
        // Event handler untuk tombol salin (gunakan .off().on() untuk menghindari multiple bindings)
        $('body').off('click', '.copy-code-button').on('click', '.copy-code-button', function() {
            var code = $(this).data('code');
            copyToClipboard(code);
            
            var $button = $(this);
            $button.text('Tersalin!');
            
            setTimeout(function() {
                $button.text('Salin Kode');
            }, 2000);
        });
    }
    
    // Fungsi untuk menyalin ke clipboard
    function copyToClipboard(text) {
        var $temp = $('<input>');
        $('body').append($temp);
        $temp.val(text).select();
        document.execCommand('copy');
        $temp.remove();
    }
    
    // Animasi progress bar
    if ($('.tracking-progress').length > 0) {
        // Jalankan animasi setelah elemen mungkin dimuat/diubah oleh AJAX jika status tracking diperbarui secara dinamis
        // Atau cukup jalankan sekali jika halaman tracking statis setelah load
        setTimeout(function() {
            $('.progress-fill').each(function() {
                var $progressFill = $(this);
                var width = $progressFill.data('percentage') || ($progressFill.width() / $progressFill.parent().width() * 100);
                // Reset dulu ke 0% sebelum animasi, untuk kasus jika progress bar di-render ulang
                $progressFill.css('width', '0%').animate({
                    width: width + '%'
                }, 800);
            });
        }, 300);
    }
    
    // Style untuk form dengan error dan tombol salin
    // Pastikan style ini tidak bentrok dengan yang ada di tracking-form-css.css
    // Jika sudah ada di CSS, blok ini bisa lebih minimalis atau dihapus.
    var existingStyleTag = $('head style#form-tracking-dynamic-styles');
    if (existingStyleTag.length === 0) {
        $('<style id="form-tracking-dynamic-styles">' +
          '.has-error input, .has-error textarea, .has-error select { border-color: #ff4d4f !important; } ' +
          '.has-error .checkbox-group label, .has-error .radio-inline { color: #ff4d4f !important; } ' +
          '.copy-code-button { background-color: #1890ff; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; margin-top: 10px; font-weight: 600; transition: background-color 0.3s; } ' +
          '.copy-code-button:hover { background-color: #40a9ff; }' +
          '</style>').appendTo('head');
    }

});
// [AKHIR FILE tracking-form-script.js]