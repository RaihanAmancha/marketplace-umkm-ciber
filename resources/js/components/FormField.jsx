import { useState } from 'react';
import { Eye, EyeOff } from 'lucide-react';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { cn } from '@/lib/utils';

export function FormField({
    label,
    name,
    type = 'text',
    required = false,
    hint = null,
    error = null,
    multiline = false,
    rows = 3,
    className = '',
    children,
    ...props
}) {
    const [showPassword, setShowPassword] = useState(false);
    const isPassword = type === 'password';
    const hasError = Boolean(error);
    const describedBy = [hint ? `${name}-hint` : null, hasError ? `${name}-error` : null]
        .filter(Boolean)
        .join(' ');

    return (
        <div
            className="flex flex-col gap-1.5"
            data-invalid={hasError ? 'true' : undefined}
            data-disabled={props.disabled ? 'true' : undefined}
        >
            {label && (
                <Label
                    htmlFor={name}
                    className={cn(
                        'block text-xs font-semibold text-foreground/90',
                        hasError && 'text-destructive'
                    )}
                >
                    {label}
                    {required && (
                        <span className="ml-0.5 text-destructive" aria-hidden="true">
                            *
                        </span>
                    )}
                </Label>
            )}

            <div className="relative">
                {children ? (
                    children
                ) : multiline ? (
                    <Textarea
                        id={name}
                        name={name}
                        rows={rows}
                        required={required}
                        aria-invalid={hasError || undefined}
                        aria-describedby={describedBy || undefined}
                        className={cn(
                            'min-h-20 border-input bg-card px-3.5 py-2.5 text-sm shadow-[var(--shadow-xs)] focus-visible:border-primary focus-visible:ring-ring/20',
                            hasError && 'border-destructive focus-visible:border-destructive focus-visible:ring-destructive/20',
                            className
                        )}
                        {...props}
                    />
                ) : (
                    <Input
                        id={name}
                        name={name}
                        type={isPassword && showPassword ? 'text' : type}
                        required={required}
                        aria-invalid={hasError || undefined}
                        aria-describedby={describedBy || undefined}
                        className={cn(
                            'h-11 border-input bg-card px-3.5 text-sm shadow-[var(--shadow-xs)] focus-visible:border-primary focus-visible:ring-ring/20 sm:h-10',
                            isPassword && 'pr-11',
                            hasError && 'border-destructive focus-visible:border-destructive focus-visible:ring-destructive/20',
                            className
                        )}
                        {...props}
                    />
                )}

                {isPassword && !children && !multiline && (
                    <button
                        type="button"
                        onClick={() => setShowPassword((prev) => !prev)}
                        aria-label={showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'}
                        aria-pressed={showPassword}
                        className="absolute top-1/2 right-1.5 flex size-9 -translate-y-1/2 cursor-pointer items-center justify-center rounded-md text-muted-foreground transition-colors duration-150 hover:bg-muted hover:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    >
                        {showPassword ? (
                            <EyeOff className="size-4.5" aria-hidden="true" />
                        ) : (
                            <Eye className="size-4.5" aria-hidden="true" />
                        )}
                    </button>
                )}
            </div>

            {hint && (
                <p id={`${name}-hint`} className="text-xs text-muted-foreground">
                    {hint}
                </p>
            )}

            {hasError && (
                <p id={`${name}-error`} role="alert" className="text-xs font-medium text-destructive">
                    {error}
                </p>
            )}
        </div>
    );
}
