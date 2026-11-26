import * as React from 'react';
import { cn } from 'cn';
import { Head, Link } from '@inertiajs/react';
import { useLaravelReactI18n } from 'laravel-react-i18n';
import {
  ArrowRightIcon,
  CalendarIcon,
  DotIcon,
  UserIcon,
  MailIcon,
  CopyIcon,
} from 'lucide-react';
import {
  SiFacebook,
  SiLine,
  SiLinkedin,
  SiTelegram,
  SiThreads,
  SiWhatsapp,
  SiX,
} from '@icons-pack/react-simple-icons';
import {
  EmailShareButton,
  FacebookShareButton,
  LineShareButton,
  LinkedinShareButton,
  TelegramShareButton,
  ThreadsShareButton,
  WhatsappShareButton,
  XShareButton,
} from 'react-share';
import { useClipboard } from '@mantine/hooks';
import DOMPurify from 'isomorphic-dompurify';
import { LightGallery } from '@lightgallery/react';
import Thumbnail from '@lightgallery/react/plugins/thumbnail';
import Zoom from '@lightgallery/react/plugins/zoom';
import Autoplay from '@lightgallery/react/plugins/autoplay';
import {
  Breadcrumb,
  BreadcrumbItem,
  BreadcrumbLink,
  BreadcrumbList,
  BreadcrumbPage,
  BreadcrumbSeparator,
} from '@/components/ui/breadcrumb';
import { AspectRatio } from '@/components/ui/aspect-ratio';
import { Badge } from '@/components/ui/badge';
import { Button, buttonVariants } from '@/components/ui/button';
import { GalleryCard } from '@/pages/gallery/photos/list';
import {
  category as galleryCategory,
  index as galleryIndex,
  show as galleryShow,
} from '@/routes/gallery/photos';
import type { Gallery } from '@/types/gallery';
import type { SEO } from '@/types/seo';

import 'lightgallery/css/lightgallery.css';
import 'lightgallery/css/lg-thumbnail.css';
import 'lightgallery/css/lg-zoom.css';
import 'lightgallery/css/lg-autoplay.css';

export default function GalleryPhotoShowPage({
  seo,
  gallery,
  suggestions,
}: {
  seo: SEO;
  gallery: Gallery;
  suggestions: Gallery[];
}) {
  const [container, setContainer] = React.useState<HTMLElement | null>(null);
  const { t } = useLaravelReactI18n();

  const content = DOMPurify.sanitize(gallery.content);
  const [category] = gallery.categories;
  const images = gallery.images.map((photo) => ({
    src: photo.image.url,
    thumb: photo.image.url,
    alt: photo.alt,
  }));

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

      <article className="bg-background border-b py-12 lg:py-16">
        <div className="mx-auto max-w-(--breakpoint-xl) px-4 sm:px-6 lg:px-8">
          <Breadcrumb className="mb-8">
            <BreadcrumbList>
              <BreadcrumbItem>
                <BreadcrumbLink
                  render={
                    <Link href="/" className="relative">
                      {t('portal.common.home')}
                    </Link>
                  }
                />
              </BreadcrumbItem>
              <BreadcrumbSeparator />
              <BreadcrumbItem>
                <BreadcrumbLink
                  render={
                    <Link href={galleryIndex()} className="relative">
                      {t('portal.photos.title')}
                    </Link>
                  }
                />
              </BreadcrumbItem>
              <BreadcrumbSeparator />
              <BreadcrumbItem>
                <BreadcrumbLink
                  render={
                    <Link
                      href={galleryCategory(category.slug)}
                      className="relative"
                    >
                      {category.name}
                    </Link>
                  }
                />
              </BreadcrumbItem>
              <BreadcrumbSeparator />
              <BreadcrumbItem>
                <BreadcrumbPage>{gallery.title}</BreadcrumbPage>
              </BreadcrumbItem>
            </BreadcrumbList>
          </Breadcrumb>

          <div className="mx-auto max-w-3xl">
            <header className="w-full text-center">
              <div className="mb-4 flex flex-wrap items-center justify-center gap-2">
                {gallery.categories.map((category) => (
                  <Badge
                    key={category.id}
                    className="bg-primary/10 text-primary [a]:hover:bg-primary/20"
                    render={
                      <Link
                        href={galleryCategory(category.slug)}
                        className="relative"
                      >
                        {category.name}
                      </Link>
                    }
                  />
                ))}
              </div>

              <h1 className="text-foreground mb-6 text-3xl font-semibold tracking-tight text-balance sm:text-4xl md:text-5xl md:tracking-tighter">
                {gallery.title}
              </h1>

              <div className="flex flex-wrap items-center justify-center gap-x-1 gap-y-2">
                <div className="text-muted-foreground flex items-center gap-1.5 text-sm">
                  <UserIcon className="h-4 w-4" /> {gallery.created_by}
                </div>

                <DotIcon className="text-muted-foreground" />

                <div className="text-muted-foreground flex items-center gap-1.5 text-sm">
                  <CalendarIcon className="size-4" /> {gallery.published_at}
                </div>
              </div>
            </header>

            <AspectRatio
              ratio={16 / 9}
              className="mt-12 overflow-hidden rounded-2xl border"
            >
              <div ref={setContainer} className="bg-muted size-full" />

              {container && (
                <LightGallery
                  container={container}
                  open
                  closable={false}
                  showMaximizeIcon
                  slides={images}
                  plugins={[Thumbnail, Zoom, Autoplay]}
                  autoplay={{
                    slideShowAutoplay: true,
                    slideShowInterval: 3000,
                    autoplayControls: true,
                    progressBar: true,
                  }}
                  allowMediaOverlap
                  thumbnail={{
                    toggleThumb: true,
                  }}
                />
              )}
            </AspectRatio>

            <div className="mt-12 flex flex-col gap-6">
              <div
                className="prose prose-lg dark:prose-invert prose-a:text-primary prose-img:rounded-lg max-w-none"
                dangerouslySetInnerHTML={{ __html: content }}
              />
            </div>

            <div className="mt-8 border-t pt-6">
              <p className="text-foreground mb-4 text-sm font-medium">
                {t('portal.photos.share')}
              </p>

              <ShareButtons gallery={gallery} />
            </div>
          </div>
        </div>
      </article>

      <section className="bg-muted/40 py-12 lg:py-16">
        <div className="mx-auto flex max-w-(--breakpoint-xl) flex-col items-start gap-12 px-4 py-10 sm:px-6 lg:flex-row lg:px-8 lg:py-16">
          <div className="m-0 block h-auto w-full p-0">
            <div className="flex items-center justify-between gap-4">
              <h2 className="truncate text-[1.5rem] font-semibold tracking-tight">
                {t('portal.photos.related')}
              </h2>

              <Link
                href={galleryIndex()}
                className={cn(
                  buttonVariants({ size: 'lg', variant: 'ghost' }),
                  'w-auto',
                )}
              >
                {t('portal.common.view_all')}
                <ArrowRightIcon data-icon="inline-end" />
              </Link>
            </div>

            <div className="mt-4 grid auto-rows-fr gap-8 md:grid-cols-2 lg:grid-cols-4">
              {suggestions.map((suggestion) => (
                <GalleryCard key={suggestion.id} gallery={suggestion} />
              ))}
            </div>
          </div>
        </div>
      </section>
    </React.Fragment>
  );
}

function ShareButtons({ gallery }: { gallery: Gallery }) {
  const clipboard = useClipboard({ timeout: 500 });
  const { t } = useLaravelReactI18n();

  const shareButtons = [
    {
      key: 'email',
      label: 'Email',
      ShareButton: EmailShareButton,
      Icon: MailIcon,
      subject: gallery.title,
      body: gallery.description,
    },
    {
      key: 'facebook',
      label: 'Facebook',
      ShareButton: FacebookShareButton,
      Icon: SiFacebook,
    },
    {
      key: 'line',
      label: 'Line',
      ShareButton: LineShareButton,
      Icon: SiLine,
      text: gallery.title,
    },
    {
      key: 'linkedin',
      label: 'LinkedIn',
      ShareButton: LinkedinShareButton,
      Icon: SiLinkedin,
    },
    {
      key: 'telegram',
      label: 'Telegram',
      ShareButton: TelegramShareButton,
      Icon: SiTelegram,
      text: gallery.title,
    },
    {
      key: 'threads',
      label: 'Threads',
      ShareButton: ThreadsShareButton,
      Icon: SiThreads,
      text: gallery.title,
    },
    {
      key: 'whatsapp',
      label: 'WhatsApp',
      ShareButton: WhatsappShareButton,
      Icon: SiWhatsapp,
      message: gallery.title,
      separator: ':: ',
    },
    {
      key: 'twitter',
      label: 'Twitter/X',
      ShareButton: XShareButton,
      Icon: SiX,
      text: gallery.title,
    },
  ] as const;

  return (
    <div className="flex flex-wrap gap-2">
      {shareButtons.map(({ key, label, ShareButton, Icon, ...props }) => (
        <ShareButton
          key={key}
          className={cn(buttonVariants({ size: 'lg' }), 'w-auto')}
          url={galleryShow.url(gallery.slug)}
          resetButtonStyle={false}
          {...props}
        >
          <Icon data-icon="inline-start" /> {label}
        </ShareButton>
      ))}

      <Button
        variant="outline"
        size="lg"
        onClick={() => clipboard.copy(galleryShow.url(gallery.slug))}
      >
        {clipboard.copied ? (
          t('portal.common.link_copied')
        ) : (
          <React.Fragment>
            <CopyIcon data-icon="inline-start" /> {t('portal.common.copy_link')}
          </React.Fragment>
        )}
      </Button>
    </div>
  );
}
