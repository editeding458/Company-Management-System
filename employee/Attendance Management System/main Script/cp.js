
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle current password visibility
            const toggleCurrentPassword = document.getElementById('toggleCurrentPassword');
            const currentPassword = document.getElementById('current_password');
            
            toggleCurrentPassword.addEventListener('click', function() {
                if (currentPassword.type === 'password') {
                    currentPassword.type = 'text';
                    toggleCurrentPassword.innerHTML = '<i class="fa fa-eye-slash"></i>';
                } else {
                    currentPassword.type = 'password';
                    toggleCurrentPassword.innerHTML = '<i class="fa fa-eye"></i>';
                }
            });
            
            // Toggle new password visibility
            const toggleNewPassword = document.getElementById('toggleNewPassword');
            const newPassword = document.getElementById('new_password');
            
            toggleNewPassword.addEventListener('click', function() {
                if (newPassword.type === 'password') {
                    newPassword.type = 'text';
                    toggleNewPassword.innerHTML = '<i class="fa fa-eye-slash"></i>';
                } else {
                    newPassword.type = 'password';
                    toggleNewPassword.innerHTML = '<i class="fa fa-eye"></i>';
                }
            });
            
            // Toggle confirm password visibility
            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            const confirmPassword = document.getElementById('confirm_password');
            
            toggleConfirmPassword.addEventListener('click', function() {
                if (confirmPassword.type === 'password') {
                    confirmPassword.type = 'text';
                    toggleConfirmPassword.innerHTML = '<i class="fa fa-eye-slash"></i>';
                } else {
                    confirmPassword.type = 'password';
                    toggleConfirmPassword.innerHTML = '<i class="fa fa-eye"></i>';
                }
            });
        });
    