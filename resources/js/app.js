import {
    createIcons, ArrowRight, ArrowLeft, ArrowUpRight, Eye, EyeOff, MapPin, Clock, Phone,
    LayoutGrid, Sparkles, Scissors, CalendarDays, ClipboardList, Package, LogOut, Plus, Minus,
    CalendarCheck, CalendarPlus, Wallet, TriangleAlert, Pencil, Trash2, X, History, ShoppingBag,
    Check, Info, Search, MousePointerClick, ShieldCheck,
} from 'lucide';

const icons = {
    ArrowRight, ArrowLeft, ArrowUpRight, Eye, EyeOff, MapPin, Clock, Phone,
    LayoutGrid, Sparkles, Scissors, CalendarDays, ClipboardList, Package, LogOut, Plus, Minus,
    CalendarCheck, CalendarPlus, Wallet, TriangleAlert, Pencil, Trash2, X, History, ShoppingBag,
    Check, Info, Search, MousePointerClick, ShieldCheck,
};
const draw = () => createIcons({ icons });

document.addEventListener('DOMContentLoaded', draw);

document.addEventListener('click', e => {
    const btn = e.target.closest('[data-toggle-password]');
    if (!btn) return;
    const input = document.getElementById(btn.dataset.togglePassword);
    input.type = input.type === 'password' ? 'text' : 'password';
    btn.innerHTML = `<i data-lucide="${input.type === 'password' ? 'eye' : 'eye-off'}" class="w-4 h-4"></i>`;
    draw();
});

setTimeout(() => document.querySelectorAll('[data-toast]').forEach(t => t.remove()), 4000);
