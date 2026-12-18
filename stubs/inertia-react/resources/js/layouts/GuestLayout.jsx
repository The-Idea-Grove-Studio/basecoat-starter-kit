import ThemeSwitcher from '../components/ThemeSwitcher';

export default function GuestLayout({ children }) {
    const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

    return (
        <div className="flex min-h-screen flex-col items-center justify-center gap-6 p-6">
            <div className="flex w-full max-w-md items-center justify-between">
                <a href="/" className="text-lg font-semibold">{appName}</a>
                <ThemeSwitcher />
            </div>

            <div className="card w-full max-w-md">
                {children}
            </div>
        </div>
    );
}
