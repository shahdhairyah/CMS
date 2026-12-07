import { useEffect, useState } from 'react';
import { useLocation } from 'react-router-dom';
import Sidebar from './Sidebar';
import Header from './Header';

export default function DashboardLayout({ children }) {
  const [sidebarOpen, setSidebarOpen] = useState(false);
  const { pathname } = useLocation();
  useEffect(() => { setSidebarOpen(false); }, [pathname]);
  useEffect(() => {
    if (!sidebarOpen) return;
    const close = (event) => { if (event.key === 'Escape') setSidebarOpen(false); };
    window.addEventListener('keydown', close);
    return () => window.removeEventListener('keydown', close);
  }, [sidebarOpen]);
  return (
    <div className="cms-workspace flex min-h-screen bg-base">
      <a className="cms-skip-link" href="#cms-main">Skip to content</a>
      {sidebarOpen && (
        <>
          <button type="button" aria-label="Close navigation" className="fixed inset-0 bg-black/60 z-30 lg:hidden" onClick={() => setSidebarOpen(false)} />
          <div id="cms-mobile-navigation" className="fixed inset-y-0 left-0 z-40 lg:hidden">
            <Sidebar onNavigate={() => setSidebarOpen(false)} />
          </div>
        </>
      )}
      <div className="hidden lg:flex"><Sidebar /></div>
      <div className="flex-1 flex flex-col min-w-0">
        <Header sidebarOpen={sidebarOpen} onToggleSidebar={() => setSidebarOpen(v => !v)} />
        <main id="cms-main" tabIndex={-1} className="flex-1 min-w-0 p-6 lg:p-8">
          <div className="animate-fade-in max-w-7xl mx-auto min-w-0">{children}</div>
        </main>
      </div>
    </div>
  );
}
