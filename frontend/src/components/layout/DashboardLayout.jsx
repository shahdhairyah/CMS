import { useEffect, useState } from 'react';
import { useLocation } from 'react-router-dom';
import Sidebar from './Sidebar';
import Header from './Header';

export default function DashboardLayout({ children }) {
  const [sidebarOpen, setSidebarOpen] = useState(false);
  const { pathname } = useLocation();
  useEffect(() => { setSidebarOpen(false); }, [pathname]);
  useEffect(() => {
    if (!sidebarOpen) return undefined;
    const onKey = (event) => { if (event.key === 'Escape') setSidebarOpen(false); };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, [sidebarOpen]);

  return (
    <div className="cms-shell flex min-h-screen bg-base">
      <a href="#main-content" className="cms-skip-link">Skip to content</a>
      {sidebarOpen && (
        <button type="button" aria-label="Close navigation"
          className="fixed inset-0 bg-black/60 z-30 lg:hidden"
          onClick={() => setSidebarOpen(false)} />
      )}
      {sidebarOpen && (
        <div id="mobile-navigation" className="fixed inset-y-0 left-0 z-40 lg:hidden">
          <Sidebar onNavigate={() => setSidebarOpen(false)} />
        </div>
      )}
      <div className="hidden lg:flex">
        <Sidebar />
      </div>
      <div className="flex-1 flex flex-col min-w-0">
        <Header sidebarOpen={sidebarOpen} onToggleSidebar={() => setSidebarOpen((open) => !open)} />
        <main id="main-content" tabIndex={-1} className="flex-1 p-3 sm:p-6 lg:p-8 min-w-0">
          <div className="animate-fade-in max-w-[1600px] mx-auto min-w-0">
            {children}
          </div>
        </main>
      </div>
    </div>
  );
}
