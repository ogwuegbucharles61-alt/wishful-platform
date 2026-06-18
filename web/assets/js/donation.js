document.addEventListener('DOMContentLoaded', function () {

    /* ===============================
       DASHBOARD LINKING LOGIC
    =============================== */
    const form = document.getElementById('donationForm');

    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const donorName = document.querySelector('input[name="donor_name"]')?.value || 'Anonymous';
            const amount = document.getElementById('amount')?.value || 0;
            const level = document.getElementById('db_location')?.value || 'General';

            const dashboardData = new FormData();
            dashboardData.append('type', 'donation');
            dashboardData.append('user', donorName);
            dashboardData.append('amount', amount);
            dashboardData.append('message', 'Donated to: ' + level);

            try {
                const response = await fetch('../api-dashboard/record_activity.php', {
                    method: 'POST',
                    body: dashboardData
                });

                console.log('Dashboard response:', await response.text());
            } catch (err) {
                console.error('Dashboard logging failed:', err);
            } finally {
                form.submit(); // Continue normal donation flow
            }
        });
    }

    /* ===============================
       FORCE PRICE BUTTONS TO WORK
    =============================== */
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.amount-btn');
        if (!btn) return;

        const raw = btn.innerText.replace(/[₦,]/g, '');
        const amount = parseInt(raw, 10);

        const amountInput = document.getElementById('amount');
        if (!amountInput) return;

        amountInput.value = amount;

        document.querySelectorAll('.amount-btn').forEach(b => {
            b.style.backgroundColor = 'transparent';
            b.style.color = '#007bff';
        });

        btn.style.backgroundColor = '#007bff';
        btn.style.color = '#fff';
    });

});
