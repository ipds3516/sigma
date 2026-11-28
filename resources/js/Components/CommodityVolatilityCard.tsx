import { useState } from 'react';
import { Badge, CardPlain, Divider } from '@idds/react';
import {
    IconMinus,
    IconPackage,
    IconTrendingDown,
    IconTrendingUp,
} from '@tabler/icons-react';
import type { VolatilityItem } from '@/types/sigma';
import {
    formatDecimal,
    formatRupiah,
    formatShortDate,
    getWarningBadgeVariant,
} from '@/utils/formatters';

interface CommodityVolatilityCardProps {
    item: VolatilityItem;
    rank?: number;
}

export default function CommodityVolatilityCard({
    item,
    rank,
}: CommodityVolatilityCardProps) {
    const [imgError, setImgError] = useState(false);
    const isUp = item.direction === 'Naik';
    const isDown = item.direction === 'Turun';
    const sign = isUp ? '+' : '';
    const badgeVariant = getWarningBadgeVariant(item.warning_level);

    return (
        <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl !p-0 overflow-hidden h-full sigma-card-interactive group">
            <div className="p-5 sm:p-6 relative flex flex-col justify-between h-full">
                {rank !== undefined && (
                    <div className="absolute top-4 right-4">
                        <Badge variant="neutral" type="soft" size="md" rounded="full">
                            #{rank}
                        </Badge>
                    </div>
                )}

                <div className="flex items-start justify-between gap-4">
                    <div className="flex-1 min-w-0">
                        <div className="mb-3">
                            <Badge variant={badgeVariant} type="soft" size="md" rounded="full">
                                Status: {item.warning_level}
                            </Badge>
                        </div>

                        <h4 className="text-lg sm:text-xl font-bold text-content-primary leading-snug pr-8">
                            {item.variant_name}
                        </h4>
                        <p className="text-xs sm:text-sm text-content-secondary mt-0.5">
                            Per {item.unit}
                        </p>

                        <div className="mt-4">
                            <span className="text-2xl sm:text-3xl font-bold text-content-primary tracking-tight">
                                {formatRupiah(item.current_price)}
                            </span>
                        </div>

                        <div className="mt-2.5 flex items-center gap-1.5 text-sm font-semibold">
                            <span
                                className={`inline-flex items-center gap-1 ${
                                    isUp
                                        ? 'text-content-negative'
                                        : isDown
                                          ? 'text-content-positive'
                                          : 'text-content-secondary'
                                }`}
                            >
                                {isUp ? (
                                    <IconTrendingUp size={16} />
                                ) : isDown ? (
                                    <IconTrendingDown size={16} />
                                ) : (
                                    <IconMinus size={16} />
                                )}
                                {sign}
                                {formatRupiah(Math.abs(item.delta_price))} ({sign}
                                {formatDecimal(item.percentage_change, 2)}%)
                            </span>
                        </div>
                    </div>

                    <div className="shrink-0 self-center">
                        {item.icon_url && !imgError ? (
                            <img
                                src={item.icon_url}
                                alt={item.variant_name}
                                onError={() => setImgError(true)}
                                className="w-16 h-16 sm:w-24 sm:h-24 object-contain transition-transform duration-200 group-hover:scale-105"
                                loading="lazy"
                            />
                        ) : (
                            <div className="w-16 h-16 sm:w-24 sm:h-24 rounded-full bg-background-tertiary border border-stroke-primary flex items-center justify-center text-content-tertiary">
                                <IconPackage size={32} stroke={1.5} />
                            </div>
                        )}
                    </div>
                </div>

                <div className="mt-4">
                    <Divider light className="mb-3" />
                    <p className="text-xs text-content-secondary">
                        Berubah dari {formatRupiah(item.previous_price)} (
                        {formatShortDate(item.previous_date)})
                    </p>
                </div>
            </div>
        </CardPlain>
    );
}
