document.addEventListener('DOMContentLoaded', function () {
    const overlay = document.getElementById('wizardOverlay');
    const step1 = document.getElementById('wizardStep1');
    const step2 = document.getElementById('wizardStep2');

    if (sessionStorage.getItem('wizardSeen')) {
        return;
    }

    overlay.style.display = 'flex';

    document.getElementById('wizardStartBtn').addEventListener('click', function () {
        step1.style.display = 'none';
        step2.style.display = 'block';
    });

    document.getElementById('wizardSkip1').addEventListener('click', function (e) {
        e.preventDefault();
        closeWizard();
    });

    document.getElementById('wizardSkip2').addEventListener('click', function (e) {
        e.preventDefault();
        closeWizard();
    });

    document.getElementById('wizardShowBtn').addEventListener('click', function () {
        const wizardChecks = document.querySelectorAll('.wizard-category:checked');
        const mainChecks = document.querySelectorAll('.category-filter');

        wizardChecks.forEach(function (wc) {
            mainChecks.forEach(function (mc) {
                if (mc.value === wc.value) {
                    mc.checked = true;
                    mc.dispatchEvent(new Event('change'));
                }
            });
        });

        closeWizard();
    });

    function closeWizard() {
        sessionStorage.setItem('wizardSeen', '1');
        overlay.style.display = 'none';
    }
});