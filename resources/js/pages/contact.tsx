import * as React from 'react';
import { Head, Link, usePage } from '@inertiajs/react';
import { useLaravelReactI18n } from 'laravel-react-i18n';
import { MailIcon, MapPinIcon, PhoneIcon } from 'lucide-react';
import { Card } from '@/components/ui/card';
import { AspectRatio } from '@/components/ui/aspect-ratio';
import {
  Map,
  MapControls,
  MapMarker,
  MarkerContent,
  MarkerLabel,
} from '@/components/ui/map';
import type { ContactInfo, PageProps } from '@/types/contact';
import type { GeneralSettings } from '@/types/settings';

function getGoogleMapsUrl(latitude: number, longitude: number) {
  return `https://www.google.com/maps/search/?api=1&query=${latitude},${longitude}`;
}

export default function ContactPage() {
  const {
    seo,
    settings: { general },
  } = usePage<PageProps>().props;
  const { t } = useLaravelReactI18n();

  const contactItems: ContactInfo[] = [
    {
      icon: MailIcon,
      title: 'portal.contact.email',
      href: `mailto:${general.support_email}`,
      label: general.support_email,
    },
    {
      icon: MapPinIcon,
      title: 'portal.contact.office',
      href: getGoogleMapsUrl(general.latitude, general.longitude),
      label: general.company_office,
    },
    {
      icon: PhoneIcon,
      title: 'portal.contact.phone',
      href: `tel:${general.support_phone}`,
      label: general.support_phone,
    },
  ];

  return (
    <React.Fragment>
      <Head title={seo.title}>
        {seo.meta.map((meta) => (
          <meta key={meta['head-key']} {...meta} />
        ))}
        {seo.link.map((link) => (
          <link
            key={link['head-key']}
            head-key={link['head-key']}
            rel={link.rel}
            href={link.href}
            {...(link.hreflang ? { hrefLang: link.hreflang } : {})}
          />
        ))}
      </Head>

      <section className="bg-primary relative isolate overflow-hidden border-b bg-[url(../images/contact.webp)] bg-cover bg-center py-12 bg-blend-luminosity before:absolute before:inset-0 before:-z-10 before:bg-black/60 lg:py-16">
        <div className="relative mx-auto max-w-(--breakpoint-xl) px-4 sm:px-6 lg:px-8">
          <div className="mx-auto max-w-3xl text-center">
            <h2 className="mb-4 text-4xl font-medium tracking-tight text-white">
              {t('portal.contact.title')}
            </h2>

            <p className="mt-0 text-xl text-white/80 md:text-2xl">
              {t('portal.contact.description')}
            </p>
          </div>
        </div>
      </section>

      <section className="bg-muted/40 py-12 lg:py-16">
        <div className="mx-auto flex max-w-(--breakpoint-lg) flex-col items-start gap-12 px-4 py-10 sm:px-6 lg:flex-row lg:px-8 lg:py-16">
          <div className="m-0 block h-auto w-full p-0">
            <div className="mt-0 grid auto-rows-fr gap-8 md:grid-cols-3 lg:grid-cols-3">
              {contactItems.map((item) => (
                <ContactInfoItem key={item.title} item={item} />
              ))}
            </div>

            <div className="mt-8 flex items-center justify-between gap-4">
              <MapInfoLocation general={general} />
            </div>
          </div>
        </div>
      </section>
    </React.Fragment>
  );
}

function MapInfoLocation({ general }: { general: GeneralSettings }) {
  const coordinate = [general.longitude, general.latitude] as [number, number];

  return (
    <Card className="relative z-0 w-full p-4">
      <AspectRatio
        ratio={16 / 9}
        className="relative w-full overflow-hidden border-none"
      >
        <Map
          className="size-full!"
          center={coordinate}
          zoom={12}
          styles={{
            light: 'https://tiles.openfreemap.org/styles/liberty',
            dark: 'https://tiles.openfreemap.org/styles/dark',
          }}
        >
          <MapControls
            position="top-right"
            showZoom
            showCompass
            showLocate
            showFullscreen
          />

          <MapMarker longitude={coordinate[0]} latitude={coordinate[1]}>
            <MarkerContent>
              <MapPinIcon />
              <MarkerLabel className="font-bold" position="bottom">
                {general.site_name}
              </MarkerLabel>
            </MarkerContent>
          </MapMarker>
        </Map>
      </AspectRatio>
    </Card>
  );
}

function ContactInfoItem({ item }: { item: ContactInfo }) {
  const { t } = useLaravelReactI18n();

  return (
    <div className="bg-card flex size-full flex-row items-center gap-4 rounded-2xl border p-6 text-left md:flex-col md:text-center">
      <div className="border-border/30 bg-primary/5 text-primary dark:bg-primary/10 flex h-12 w-12 items-center justify-center rounded-full border shadow-xl/2">
        <item.icon />
      </div>

      <div className="min-w-0 flex-1 space-y-2">
        <h3 className="text-lg font-medium">{t(item.title)}</h3>

        {item.label ? (
          <Link
            href={item.href}
            className="text-muted-foreground wrap-anywhere"
            target="_blank"
          >
            {item.label}
          </Link>
        ) : (
          <span className="text-muted-foreground">-</span>
        )}
      </div>
    </div>
  );
}
