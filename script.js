// Anggota Kelompok 4:
// - Bagus Athallah              (24060123120002)
// - Aulia Raffa Satria          (24060123140050)
// - Agathan Khairy Bowo Laksono (24060123140129)
// - Aura Cantika Nabila Amelia  (24060123140161)

document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');
    const errorModal = document.getElementById('errorModal');
    const successModal = document.getElementById('successModal');
    const errorOkBtn = document.getElementById('errorOkBtn');
    const successOkBtn = document.getElementById('successOkBtn');
    const errorMessage = document.getElementById('errorMessage');

    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            if (password.length >= 8) strength += 25;
            if (password.match(/[A-Z]/)) strength += 25;
            if (password.match(/[a-z]/)) strength += 25;
            if (password.match(/[0-9]/)) strength += 25;
            
            strengthBar.style.width = strength + '%';
            
            if (strength <= 25) {
                strengthBar.style.backgroundColor = '#ff5252';
                strengthText.textContent = 'Weak';
                strengthText.style.color = '#ff5252';
            } else if (strength <= 50) {
                strengthBar.style.backgroundColor = '#ffba52';
                strengthText.textContent = 'Fair';
                strengthText.style.color = '#ffba52';
            } else if (strength <= 75) {
                strengthBar.style.backgroundColor = '#52c0ff';
                strengthText.textContent = 'Good';
                strengthText.style.color = '#52c0ff';
            } else {
                strengthBar.style.backgroundColor = '#4CAF50';
                strengthText.textContent = 'Strong';
                strengthText.style.color = '#4CAF50';
            }
        });
    }

    function closeErrorModal() {
        errorModal.style.display = 'none';
    }
    
    function closeSuccessModal() {
        successModal.style.display = 'none';
    }

    if (errorOkBtn) {
        errorOkBtn.addEventListener('click', closeErrorModal);
    }
    
    if (successOkBtn) {
        successOkBtn.addEventListener('click', closeSuccessModal);
    }

    window.addEventListener('click', function(event) {
        if (event.target === errorModal) {
            closeErrorModal();
        }
        if (event.target === successModal) {
            closeSuccessModal();
        }
    });

    const inputs = document.querySelectorAll('input[type="text"], input[type="password"]');
    inputs.forEach(input => {
        input.addEventListener('mouseover', function() {
            if (!this.classList.contains('error-input')) {
                this.style.borderColor = '#a0b3cc';
            }
        });
        
        input.addEventListener('mouseout', function() {
            if (!this.classList.contains('error-input') && !this.matches(':focus')) {
                this.style.borderColor = '#e1e5ea';
            }
        });
    });

    const form = document.getElementById('signupForm');
    if (form) {
        form.addEventListener('submit', function() {
            document.querySelector('.submit-btn').classList.add('submitting');
        });
    }
});

function showErrorMessage(message) {
    const errorModal = document.getElementById('errorModal');
    const errorMessage = document.getElementById('errorMessage');
    
    errorMessage.textContent = message;
    errorModal.style.display = 'flex';
}

function showSuccessMessage() {
    const successModal = document.getElementById('successModal');
    successModal.style.display = 'flex';
}