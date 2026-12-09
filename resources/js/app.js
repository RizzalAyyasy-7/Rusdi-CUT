import {
    createIcons, ArrowRight, ArrowLeft, ArrowUpRight, Eye, EyeOff, MapPin, Clock, Phone,
    LayoutGrid, Sparkles, Scissors, Calendar, CalendarDays, ClipboardList, Package, LogOut, Plus, Minus,
    CalendarCheck, CalendarPlus, Wallet, TriangleAlert, Pencil, Trash2, X, History, ShoppingBag,
    Check, Info, Search, MousePointerClick, ShieldCheck,
} from 'lucide';

const icons = {
    ArrowRight, ArrowLeft, ArrowUpRight, Eye, EyeOff, MapPin, Clock, Phone,
    LayoutGrid, Sparkles, Scissors, Calendar, CalendarDays, ClipboardList, Package, LogOut, Plus, Minus,
    CalendarCheck, CalendarPlus, Wallet, TriangleAlert, Pencil, Trash2, X, History, ShoppingBag,
    Check, Info, Search, MousePointerClick, ShieldCheck,
};
const draw = () => createIcons({ icons });

document.addEventListener('DOMContentLoaded', draw);

const formatTanggalId = val => {
    if (!val) return '';
    const [y, m, d] = val.split('-').map(Number);
    if (!y || !m || !d) return val;
    return new Date(Date.UTC(y, m - 1, d)).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        timeZone: 'UTC',
    });
};

const syncDatePicker = input => {
    const wrap = input.closest('[data-date-picker]');
    if (!wrap) return;
    const label = wrap.querySelector('[data-date-text]');
    const placeholder = wrap.dataset.placeholder || 'Pilih tanggal';
    if (input.value) {
        label.textContent = formatTanggalId(input.value);
        label.classList.remove('text-mute');
        label.classList.add('text-ink');
    } else {
        label.textContent = placeholder;
        label.classList.add('text-mute');
        label.classList.remove('text-ink');
    }
};

document.addEventListener('click', e => {
    const btn = e.target.closest('[data-toggle-password]');
    if (btn) {
        const input = document.getElementById(btn.dataset.togglePassword);
        input.type = input.type === 'password' ? 'text' : 'password';
        btn.innerHTML = `<i data-lucide="${input.type === 'password' ? 'eye' : 'eye-off'}" class="w-4 h-4"></i>`;
        draw();
        return;
    }

    const dateBtn = e.target.closest('[data-date-btn]');
    if (!dateBtn) return;
    const wrap = dateBtn.closest('[data-date-picker]');
    const input = wrap?.querySelector('[data-date-input]');
    if (!input) return;
    if (typeof input.showPicker === 'function') {
        try {
            input.showPicker();
            return;
        } catch (_) {}
    }
    input.focus();
    input.click();
});

document.addEventListener('change', e => {
    const input = e.target.closest('[data-date-input]');
    if (!input) return;
    syncDatePicker(input);
    if (input.dataset.autoSubmit === '1' && input.form) {
        input.form.submit();
    }
});

document.addEventListener('sync-date', e => {
    const input = e.target.closest('[data-date-input]');
    if (input) syncDatePicker(input);
});

setTimeout(() => document.querySelectorAll('[data-toast]').forEach(t => t.remove()), 4000);
