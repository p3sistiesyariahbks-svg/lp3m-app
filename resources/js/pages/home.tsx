import * as React from 'react';
import { cn } from 'cn';
import { Head, Link, InfiniteScroll, usePage } from '@inertiajs/react';
import { useLaravelReactI18n } from 'laravel-react-i18n';
import {
  ArrowRightIcon,
  BadgeCheck,
  ChevronRightIcon,
  LinkIcon,
} from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import {
  Empty,
  EmptyDescription,
  EmptyHeader,
  EmptyMedia,
  EmptyTitle,
} from '@/components/ui/empty';
import { ScrollArea } from '@/components/ui/scroll-area';
import { Spinner } from '@/components/ui/spinner';
import {
  Item,
  ItemActions,
  ItemContent,
  ItemDescription,
  ItemGroup,
  ItemTitle,
} from '@/components/ui/item';
import { Badge } from '@/components/ui/badge';
import { buttonVariants } from '@/components/ui/button';
import {
  Marquee,
  MarqueeContent,
  MarqueeEdge,
  MarqueeItem,
} from '@/components/ui/marquee';
import { AspectRatio } from '@/components/ui/aspect-ratio';
import { NumberTicker } from '@/components/ui/number-ticker';
import { NewsCard, NewsEmptyState } from '@/pages/news/list';
import {
  GalleryCard as PhotoCard,
  GalleryEmptyState as PhotoEmptyState,
} from '@/pages/gallery/photos/list';
import {
  GalleryCard as VideoCard,
  GalleryEmptyState as VideoEmptyState,
} from '@/pages/gallery/videos/list';
import { AnnouncementEmptyState } from '@/pages/announcements/show';
import { show as announcementShow } from '@/routes/announcements';
import { index as newsIndex } from '@/routes/news';
import { index as photosIndex } from '@/routes/gallery/photos';
import { index as videosIndex } from '@/routes/gallery/videos';
import type { PageProps } from '@/types/home';

const statistics = [
  { label: 'portal.home.impact.research', value: 125 },
  { label: 'portal.home.impact.community_service', value: 85 },
  { label: 'portal.home.impact.publications', value: 240 },
  { label: 'portal.home.impact.collaborations', value: 32 },
] as const;

export default function HomePage() {
  const { seo, news, photos, videos, announcements, partners } =
    usePage<PageProps>().props;
  const { t } = useLaravelReactI18n();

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

      <section className="bg-primary relative isolate flex items-center justify-center overflow-hidden border-b bg-[url(../images/home.webp)] bg-cover bg-center py-12 bg-blend-luminosity before:absolute before:inset-0 before:-z-10 before:bg-black/60 lg:py-16">
        <div className="mx-auto w-full max-w-(--breakpoint-xl) px-4 py-10 sm:px-6 lg:px-8 lg:py-16">
          <div className="relative z-10 mx-auto max-w-4xl text-center">
            <Badge
              className="bg-background/90 text-primary rounded-full border-transparent py-1"
              variant="secondary"
            >
              <BadgeCheck data-icon="inline-start" />
              {t('portal.home.badge')}
            </Badge>

            <h1 className="mx-auto mt-6 max-w-4xl text-4xl font-medium tracking-tight text-white sm:text-[2.75rem] md:text-6xl/[1.2]">
              {t('portal.home.title')}
            </h1>

            <p className="mx-auto mt-6 max-w-2xl text-xl text-white/80 md:text-2xl/normal">
              {t('portal.home.description')}
            </p>
          </div>
        </div>
      </section>

      <section className="bg-muted/40 border-b py-12 lg:py-16">
        <div className="mx-auto flex max-w-(--breakpoint-xl) flex-col items-start gap-12 px-4 py-10 sm:px-6 lg:flex-row lg:px-8 lg:py-16">
          <div className="m-0 block h-auto w-full p-0">
            <div className="flex flex-col items-center justify-between gap-4">
              <h2 className="text-center text-4xl font-medium tracking-tight md:text-4xl">
                {t('portal.home.impact.title')}
              </h2>
              <p className="text-muted-foreground mt-2 text-center text-xl md:text-2xl">
                {t('portal.home.impact.description')}
              </p>
            </div>

            <div className="mt-14 grid auto-rows-fr gap-8 md:grid-cols-2 lg:grid-cols-4">
              {statistics.map((statistic) => (
                <div
                  key={statistic.label}
                  className="bg-card min-w-0 rounded-2xl border p-6"
                >
                  <NumberTicker
                    value={statistic.value}
                    startValue={0}
                    className="text-5xl font-medium tracking-tighter whitespace-pre-wrap"
                  >
                    {statistic.value}
                  </NumberTicker>

                  <p className="text-foreground/80 mt-4 text-lg">
                    {t(statistic.label)}
                  </p>
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>

      <section className="bg-muted/40 border-b py-12 lg:py-16">
        <div className="mx-auto flex max-w-(--breakpoint-xl) flex-col items-start gap-12 px-4 py-10 sm:px-6 lg:flex-row lg:px-8 lg:py-16">
          <div className="flex w-full min-w-0 flex-1 flex-col gap-12">
            <div className="m-0 block h-auto w-full p-0">
              <div className="flex items-center justify-between gap-4">
                <h2 className="truncate text-[1.5rem] font-semibold tracking-tight">
                  {t('portal.home.sections.news')}
                </h2>

                <Link
                  href={newsIndex()}
                  className={cn(
                    buttonVariants({ size: 'lg', variant: 'ghost' }),
                    'w-auto',
                  )}
                >
                  {t('portal.common.view_all')}
                  <ArrowRightIcon data-icon="inline-end" />
                </Link>
              </div>

              {news.length > 0 ? (
                <div className="mt-4 grid auto-rows-fr gap-8 md:grid-cols-2 lg:grid-cols-3">
                  {news.map((news) => (
                    <NewsCard key={news.id} news={news} />
                  ))}
                </div>
              ) : (
                <NewsEmptyState />
              )}
            </div>

            <div className="m-0 block h-auto w-full p-0">
              <div className="flex items-center justify-between gap-4">
                <h2 className="truncate text-[1.5rem] font-semibold tracking-tight">
                  {t('portal.home.sections.photos')}
                </h2>

                <Link
                  href={photosIndex()}
                  className={cn(
                    buttonVariants({ size: 'lg', variant: 'ghost' }),
                    'w-auto',
                  )}
                >
                  {t('portal.common.view_all')}
                  <ArrowRightIcon data-icon="inline-end" />
                </Link>
              </div>

              {photos.length > 0 ? (
                <div className="mt-4 grid auto-rows-fr gap-8 md:grid-cols-2 lg:grid-cols-3">
                  {photos.map((photo) => (
                    <PhotoCard key={photo.id} gallery={photo} />
                  ))}
                </div>
              ) : (
                <PhotoEmptyState />
              )}
            </div>

            <div className="m-0 block h-auto w-full p-0">
              <div className="flex items-center justify-between gap-4">
                <h2 className="truncate text-[1.5rem] font-semibold tracking-tight">
                  {t('portal.home.sections.videos')}
                </h2>

                <Link
                  href={videosIndex()}
                  className={cn(
                    buttonVariants({ size: 'lg', variant: 'ghost' }),
                    'w-auto',
                  )}
                >
                  {t('portal.common.view_all')}
                  <ArrowRightIcon data-icon="inline-end" />
                </Link>
              </div>

              {videos.length > 0 ? (
                <div className="mt-4 grid auto-rows-fr gap-8 md:grid-cols-2 lg:grid-cols-3">
                  {videos.map((video) => (
                    <VideoCard key={video.id} gallery={video} />
                  ))}
                </div>
              ) : (
                <VideoEmptyState />
              )}
            </div>
          </div>

          <aside className="sticky top-24 w-full shrink-0 lg:max-w-80">
            <Card className="gap-4 p-6">
              <CardHeader className="p-0">
                <CardTitle className="text-xl font-medium tracking-tight">
                  {t('portal.home.sections.announcements')}
                </CardTitle>
              </CardHeader>

              <CardContent className="p-0">
                {announcements.data.length > 0 ? (
                  <ScrollArea className="[&_[data-slot=scroll-area-viewport]]:scroll-fade-y h-96">
                    <InfiniteScroll
                      data="announcements"
                      onlyNext
                      preserveUrl
                      next={({ loading }) =>
                        loading && (
                          <div className="flex justify-center py-4">
                            <Spinner className="size-4" />
                          </div>
                        )
                      }
                    >
                      <ItemGroup className="gap-2">
                        {announcements.data.map((announcement) => (
                          <Item
                            key={announcement.id}
                            variant="outline"
                            render={
                              <Link href={announcementShow(announcement.slug)}>
                                <ItemContent>
                                  <ItemTitle className="line-clamp-none">
                                    {announcement.title}
                                  </ItemTitle>
                                  <ItemDescription>
                                    {announcement.published_at}
                                  </ItemDescription>
                                </ItemContent>

                                <ItemActions>
                                  <ChevronRightIcon className="size-4" />
                                </ItemActions>
                              </Link>
                            }
                          />
                        ))}
                      </ItemGroup>
                    </InfiniteScroll>
                  </ScrollArea>
                ) : (
                  <AnnouncementEmptyState />
                )}
              </CardContent>
            </Card>
          </aside>
        </div>
      </section>

      <section className="bg-background py-12 lg:py-16">
        <div className="mx-auto flex max-w-(--breakpoint-xl) flex-col items-start gap-12 px-4 py-10 sm:px-6 lg:flex-row lg:px-8 lg:py-16">
          <div className="m-0 block h-auto w-full p-0">
            <div className="flex flex-col items-center justify-between gap-4">
              <h2 className="text-center text-4xl font-medium tracking-tight md:text-4xl">
                {t('portal.home.partners.title')}
              </h2>
              <p className="text-muted-foreground mt-2 text-center text-xl md:text-2xl">
                {t('portal.home.partners.description')}
              </p>
            </div>

            {partners.length > 0 ? (
              <Marquee
                className="relative z-0 mt-14 w-full"
                aria-label={t('portal.home.partners.title')}
                pauseOnHover
                pauseOnKeyboard
              >
                <MarqueeContent>
                  {partners.map((partner) => (
                    <MarqueeItem key={partner.id}>
                      <Link
                        href={partner.url}
                        className="bg-card text-card-foreground flex w-48 flex-col gap-1 rounded-md border p-2 shadow-none"
                        target="_blank"
                      >
                        <AspectRatio
                          ratio={16 / 9}
                          className="relative w-full overflow-hidden border-none"
                        >
                          <img
                            className="bg-background size-full object-contain"
                            sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw"
                            src={partner.logo.url}
                            alt={partner.name}
                          />
                        </AspectRatio>
                      </Link>
                    </MarqueeItem>
                  ))}
                </MarqueeContent>
                <MarqueeEdge side="left" />
                <MarqueeEdge side="right" />
              </Marquee>
            ) : (
              <PartnerEmptyState />
            )}
          </div>
        </div>
      </section>
    </React.Fragment>
  );
}

export function PartnerEmptyState() {
  const { t } = useLaravelReactI18n();

  return (
    <Empty className="mt-14 border border-solid">
      <EmptyHeader>
        <EmptyMedia variant="icon">
          <LinkIcon />
        </EmptyMedia>
        <EmptyTitle>{t('portal.home.partners.empty_title')}</EmptyTitle>
        <EmptyDescription>
          {t('portal.home.partners.empty_description')}
        </EmptyDescription>
      </EmptyHeader>
    </Empty>
  );
}
