export default function PageHeader({ title, subtitle, action, premium }) {
  return (
    <div className="cms-page-header flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-7">
      <div className="min-w-0">
        <p className="cms-eyebrow">Academic workspace</p>
        <h1 className={`text-2xl sm:text-3xl font-bold tracking-tight break-words ${premium ? 'gradient-text' : 'text-white'}`}>{title}</h1>
        {subtitle && <p className="text-muted text-sm mt-2 leading-relaxed">{subtitle}</p>}
      </div>
      {action && <div className="flex-shrink-0 max-w-full">{action}</div>}
    </div>
  );
}
