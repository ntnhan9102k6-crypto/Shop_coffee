import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

function showToast(message, isSuccess = true) {
    const container = document.getElementById('ajax-toast-container');
    if (!container) return;

    const toastEl = document.createElement('div');
    toastEl.className = `toast align-items-center text-white border-0 ${isSuccess ? 'bg-success' : 'bg-danger'}`;
    toastEl.setAttribute('role', 'alert');
    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${escapeHtml(message)}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    container.appendChild(toastEl);
    const instance = new bootstrap.Toast(toastEl, { delay: 3200 });
    instance.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function updateCartBadge(totalQty) {
    document.querySelectorAll('.js-cart-count').forEach((el) => {
        el.textContent = totalQty;
    });
}

// AJAX Thêm vào giỏ hàng (FR-CART-01)
document.addEventListener('submit', async (e) => {
    const form = e.target.closest('.js-add-to-cart-form');
    if (!form) return;

    e.preventDefault();
    const btn = form.querySelector('button[type="submit"]');
    const originalHtml = btn ? btn.innerHTML : '';
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang thêm...';
    }

    try {
        const formData = new FormData(form);
        const res = await fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: formData,
        });
        const payload = await res.json();
        if (!res.ok || !payload.success) {
            showToast(payload.message || 'Không thể thêm vào giỏ hàng.', false);
            return;
        }

        updateCartBadge(payload.data.total_qty);
        showToast(payload.message || 'Đã thêm vào giỏ hàng!', true);
    } catch {
        showToast('Lỗi kết nối, vui lòng thử lại.', false);
    } finally {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    }
});

// Gợi ý tìm kiếm AJAX (FR-PRO-08)
document.querySelectorAll('.js-search-suggest-input').forEach((input) => {
    const wrapper = input.closest('.position-relative');
    const dropdown = wrapper?.querySelector('.js-search-suggest-results');
    if (!dropdown) return;

    let timer = null;
    input.addEventListener('input', () => {
        clearTimeout(timer);
        const q = input.value.trim();
        if (q.length < 2) {
            dropdown.classList.add('d-none');
            dropdown.innerHTML = '';
            return;
        }

        timer = setTimeout(async () => {
            try {
                const res = await fetch(`/search/suggest?q=${encodeURIComponent(q)}`, {
                    headers: { 'Accept': 'application/json' },
                });
                const payload = await res.json();
                if (!payload.success || !payload.data.length) {
                    dropdown.innerHTML = '<div class="p-3 text-muted small">Không tìm thấy sản phẩm phù hợp.</div>';
                    dropdown.classList.remove('d-none');
                    return;
                }

                dropdown.innerHTML = payload.data.map((item) => `
                    <a href="${escapeHtml(item.url)}" class="d-flex align-items-center gap-2 p-2 text-decoration-none text-dark border-bottom">
                        <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}" width="42" height="42" class="rounded object-fit-cover">
                        <div class="flex-grow-1">
                            <div class="small fw-semibold">${escapeHtml(item.name)}</div>
                            <div class="small text-caramel fw-bold">${escapeHtml(item.price_formatted)}</div>
                        </div>
                    </a>
                `).join('');
                dropdown.classList.remove('d-none');
            } catch {
                dropdown.classList.add('d-none');
            }
        }, 220);
    });

    document.addEventListener('click', (evt) => {
        if (!wrapper.contains(evt.target)) {
            dropdown.classList.add('d-none');
        }
    });
});

// Hiện / ẩn mật khẩu khi nhập
document.addEventListener('click', (e) => {
    const toggleBtn = e.target.closest('.js-password-toggle');
    if (!toggleBtn) return;

    const group = toggleBtn.closest('.input-group');
    const input = group?.querySelector('input');
    const icon = toggleBtn.querySelector('i');
    if (!input) return;

    const isPassword = input.getAttribute('type') === 'password';
    input.setAttribute('type', isPassword ? 'text' : 'password');
    if (icon) {
        icon.classList.toggle('bi-eye', !isPassword);
        icon.classList.toggle('bi-eye-slash', isPassword);
    }
});
