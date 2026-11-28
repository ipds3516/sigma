import { CardPlain } from '@idds/react';
import { IconInbox } from '@tabler/icons-react';
import type { ReactNode } from 'react';

interface EmptyStateCardProps {
    title: string;
    description?: string;
    icon?: ReactNode;
    action?: ReactNode;
}

export default function EmptyStateCard({
    title,
    description,
    icon,
    action,
}: EmptyStateCardProps) {
    return (
        <CardPlain className="p-8 sm:p-12 text-center bg-background-primary border border-stroke-primary rounded-xl">
            <div className="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-background-tertiary text-content-tertiary">
                {icon ?? <IconInbox size={28} stroke={1.5} />}
            </div>
            <h3 className="text-base sm:text-lg font-semibold text-content-primary">{title}</h3>
            {description && (
                <p className="mt-1.5 text-sm text-content-secondary max-w-md mx-auto">
                    {description}
                </p>
            )}
            {action && <div className="mt-5 flex justify-center">{action}</div>}
        </CardPlain>
    );
}
