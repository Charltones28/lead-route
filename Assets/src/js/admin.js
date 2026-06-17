document.addEventListener('DOMContentLoaded', () => {
    const saveBtn = document.getElementById('lead-route-save');
    const urlInput = document.getElementById('lead_route_url');
    const notices = document.getElementById('lead-route-notices');

    if (!saveBtn || !urlInput) return;

    saveBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        saveBtn.disabled = true;
        saveBtn.textContent = 'Saving...';

        try {
            const response = await fetch(leadRouteData.restUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': leadRouteData.nonce
                },
                body: JSON.stringify({
                    webhook_url: urlInput.value
                })
            });

            const result = await response.json();

            if (result.success) {
                notices.innerHTML = `<div class="notice notice-success is-dismissible"><p>${result.message}</p></div>`;
            } else {
                throw new Error('Failed to save settings.');
            }
        } catch (error) {
            notices.innerHTML = `<div class="notice notice-error is-dismissible"><p>Error: ${error.message}</p></div>`;
        } finally {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Save Settings';
        }
    });
});