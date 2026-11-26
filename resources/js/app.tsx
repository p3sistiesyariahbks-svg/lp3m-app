import { createInertiaApp } from '@inertiajs/react';
import { LaravelReactI18nProvider } from 'laravel-react-i18n';
import { ThemeProvider } from '@/components/theme-provider';
import { TooltipProvider } from '@/components/ui/tooltip';
import MainLayout from '@/layouts/main';
import { MediaContextProvider } from '@/lib/media';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';
const langFiles = import.meta.glob('/lang/*.json', {
  eager: true,
});

void createInertiaApp({
  strictMode: true,
  title: (title) => title || appName,
  progress: {
    color: 'var(--primary)',
  },
  layout: () => MainLayout,
  withApp(app, { page }) {
    const {
      settings: { general, appearance },
    } = page.props;

    return (
      <LaravelReactI18nProvider
        locale={general.site_language}
        fallbackLocale="en"
        files={langFiles}
      >
        <ThemeProvider
          attribute="class"
          storageKey="theme"
          defaultTheme={appearance.default_theme}
          enableSystem
          disableTransitionOnChange
        >
          <TooltipProvider>
            <MediaContextProvider>{app}</MediaContextProvider>
          </TooltipProvider>
        </ThemeProvider>
      </LaravelReactI18nProvider>
    );
  },
});
