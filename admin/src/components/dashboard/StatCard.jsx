
import { ArrowUpRight, ArrowDownRight } from 'lucide-react'

function StatCard({
  title,
  value,
  change,
  icon: Icon,
  color = 'terracotta',
  description = 'so với tháng trước',
}) {
  const colors = {
    terracotta: 'bg-[#F7E9E2] text-[#C86D51]',
    sage: 'bg-[#EAF0E8] text-[#7A8B7A]',
    amber: 'bg-[#F7F0DF] text-[#B28A45]',
    charcoal: 'bg-[#EEECE8] text-[#514B43]',
  }

  const isPositive = Number(change) >= 0

  return (
    <div className="rounded-2xl border border-[#E6E1D6] bg-white p-5 transition hover:-translate-y-1">
      <div className="flex items-start justify-between">
        <div>
          <p className="text-sm text-[#6E6A63]">{title}</p>

          <h3 className="mt-3 font-heading text-3xl font-bold text-[#1F1F1D]">
            {value}
          </h3>
        </div>

        <div className={`flex h-12 w-12 items-center justify-center rounded-xl ${colors[color] || colors.terracotta}`}>
          {Icon && <Icon size={23} strokeWidth={1.7} />}
        </div>
      </div>

      {change !== null && change !== undefined && (
        <div className="mt-5 flex items-center gap-2">
          <span className={`flex items-center gap-1 text-xs font-semibold ${isPositive ? 'text-[#71896E]' : 'text-[#C86D51]'}`}>
            {isPositive
              ? <ArrowUpRight size={15} />
              : <ArrowDownRight size={15} />
            }
            {Math.abs(Number(change))}%
          </span>

          <span className="text-xs text-[#999187]">
            {description}
          </span>
        </div>
      )}
    </div>
  )
}

export default StatCard
