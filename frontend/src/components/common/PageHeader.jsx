export default function PageHeader({ title, subtitle, action, premium }) {
  return (
    <div className="cms-page-heading flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
      <div><h1 className={`text-2xl sm:text-3xl font-bold tracking-tight ${premium ? 'gradient-text' : 'text-white'}`}>{title}</h1>
        {subtitle && <p className="text-muted text-sm mt-2 leading-relaxed">{subtitle}</p>}</div>
      {action && <div className="flex-shrink-0">{action}</div>}
    </div>
  );
}
