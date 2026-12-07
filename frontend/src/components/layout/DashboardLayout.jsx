import { useEffect, useRef, useState } from 'react';
import { useLocation } from 'react-router-dom';
import Sidebar from './Sidebar';
import Header from './Header';

export default function DashboardLayout({ children }) {
  const [sidebarOpen, setSidebarOpen] = useState(false);
  const { pathname } = useLocation();
  const panel = useRef(null);
  const trigger = useRef(null);
  useEffect(() => { setSidebarOpen(false); }, [pathname]);
  useEffect(() => {
    if (!sidebarOpen) return undefined;
    const previous = document.body.style.overflow;
    document.body.style.overflow = 'hidden';
    const focusable = () => [...(panel.current?.querySelectorAll('a[href], button:not([disabled]), [tabindex="0"]') || [])];
    focusable()[0]?.focus();
    const onKey = (event) => {
      if (event.key === 'Escape') setSidebarOpen(false);
      if (event.key !== 'Tab') return;
      const nodes = focusable();
      if (!nodes.length) return;
      if (event.shiftKey && document.activeElement === nodes[0]) {
        event.preventDefault(); nodes[nodes.length - 1].focus();
      } else if (!event.shiftKey && document.activeElement === nodes[nodes.length - 1]) {
        event.preventDefault(); nodes[0].focus();
      }
    };
    const onResize = () => { if (window.innerWidth >= 1024) setSidebarOpen(false); };
    window.addEventListener('keydown', onKey);
    window.addEventListener('resize', onResize);
    return () => {
      document.body.style.overflow = previous;
      window.removeEventListener('keydown', onKey);
      window.removeEventListener('resize', onResize);
      if (trigger.current?.offsetParent) trigger.current.focus();
    };
  }, [sidebarOpen]);
  return (
    <div className="cms-shell flex min-h-screen bg-base">
      <a href="#main-content" className="cms-skip">Skip to main content</a>
      {sidebarOpen && <div className="fixed inset-0 bg-black/70 z-30 lg:hidden" onClick={() => setSidebarOpen(false)} aria-hidden="true" />}
      {sidebarOpen && <div ref={panel} role="dialog" aria-modal="true" aria-label="Navigation" className="fixed inset-y-0 left-0 z-40 lg:hidden">
        <Sidebar onNavigate={() => setSidebarOpen(false)} />
      </div>}
      <div className="hidden lg:flex"><Sidebar /></div>
      <div className="flex-1 flex flex-col min-w-0">
        <Header menuButtonRef={trigger} sidebarOpen={sidebarOpen} onToggleSidebar={() => setSidebarOpen(v => !v)} />
        <main id="main-content" tabIndex={-1} className="cms-workspace flex-1 min-w-0 p-4 sm:p-6 lg:p-8">
          <div className="animate-fade-in max-w-[1600px] mx-auto">{children}</div>
        </main>
        <footer className="cms-footer px-4 sm:px-6 lg:px-8 py-4 text-xs text-muted">ADIT CMS · Academic workspace</footer>
      </div>
    </div>
  );
}
