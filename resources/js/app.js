import './bootstrap';
import Alpine from 'alpinejs';
import {
    Armchair,
    ArrowLeft,
    ArrowRight,
    Bookmark,
    BookmarkX,
    Camera,
    Check,
    ChevronDown,
    ChevronRight,
    ChevronUp,
    CircleAlert,
    CircleCheck,
    CircleX,
    Clock,
    Coffee,
    Compass,
    Copy,
    ExternalLink,
    Eye,
    EyeOff,
    FileCheck2,
    Flag,
    ImageOff,
    ImagePlus,
    Images,
    Inbox,
    Info,
    LayoutDashboard,
    LayoutGrid,
    Lock,
    LogOut,
    MapPin,
    Menu,
    MessageSquareText,
    PanelLeftClose,
    PanelLeftOpen,
    PenLine,
    Pencil,
    Phone,
    Plus,
    ReceiptText,
    RotateCcw,
    Search,
    ShieldCheck,
    SlidersHorizontal,
    Sparkles,
    Star,
    Store,
    Table2,
    Tag,
    ThumbsUp,
    Trash2,
    TriangleAlert,
    Upload,
    User,
    Utensils,
    Wallet,
    Wifi,
    X,
    ZoomIn,
    createIcons,
} from 'lucide';

const lucideIcons = {
    Armchair,
    ArrowLeft,
    ArrowRight,
    Bookmark,
    BookmarkX,
    Camera,
    Check,
    ChevronDown,
    ChevronRight,
    ChevronUp,
    CircleAlert,
    CircleCheck,
    CircleX,
    Clock,
    Coffee,
    Compass,
    Copy,
    ExternalLink,
    Eye,
    EyeOff,
    FileCheck2,
    Flag,
    ImageOff,
    ImagePlus,
    Images,
    Inbox,
    Info,
    LayoutDashboard,
    LayoutGrid,
    Lock,
    LogOut,
    MapPin,
    Menu,
    MessageSquareText,
    PanelLeftClose,
    PanelLeftOpen,
    PenLine,
    Pencil,
    Phone,
    Plus,
    ReceiptText,
    RotateCcw,
    Search,
    ShieldCheck,
    SlidersHorizontal,
    Sparkles,
    Star,
    Store,
    Table2,
    Tag,
    ThumbsUp,
    Trash2,
    TriangleAlert,
    Upload,
    User,
    Utensils,
    Wallet,
    Wifi,
    X,
    ZoomIn,
};

function renderLucideIcons(root = document) {
    if (!root || typeof root.querySelectorAll !== 'function') {
        return;
    }

    const targets = root.querySelectorAll('i[data-lucide]');
    if (targets.length === 0 && !root.querySelector('template')) {
        return;
    }

    createIcons({
        icons: lucideIcons,
        attrs: { 'stroke-width': 1.75 },
        root,
        inTemplates: true,
    });

    root.querySelectorAll('svg[data-lucide]').forEach((svg) => {
        const strokeWidth = svg.getAttribute('data-stroke-width');
        if (strokeWidth) {
            svg.setAttribute('stroke-width', strokeWidth);
        }
        svg.setAttribute('data-lucide-rendered', svg.getAttribute('data-lucide') || '');
        svg.removeAttribute('data-lucide');
    });
}

window.refreshIcons = renderLucideIcons;
window.initRatingLyIcons = renderLucideIcons;
window.Alpine = Alpine;

document.addEventListener('DOMContentLoaded', () => {
    renderLucideIcons(document);
    Alpine.start();

    if (document.body) {
        const observer = new MutationObserver((mutations) => {
            for (const mutation of mutations) {
                for (const node of mutation.addedNodes) {
                    if (node.nodeType !== Node.ELEMENT_NODE) {
                        continue;
                    }
                    if (node.matches?.('i[data-lucide]') || node.querySelector?.('i[data-lucide]')) {
                        renderLucideIcons(node.parentElement || document);
                    }
                }
            }
        });

        observer.observe(document.body, { childList: true, subtree: true });
    }
});
