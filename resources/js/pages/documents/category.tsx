import * as React from 'react';
import { Head, Link, InfiniteScroll, router, usePage } from '@inertiajs/react';
import { useLaravelReactI18n } from 'laravel-react-i18n';
import {
  Breadcrumb,
  BreadcrumbItem,
  BreadcrumbLink,
  BreadcrumbList,
  BreadcrumbPage,
  BreadcrumbSeparator,
} from '@/components/ui/breadcrumb';
import {
  Select,
  SelectContent,
  SelectGroup,
  SelectItem,
  SelectLabel,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import {
  CategoryItem,
  DocumentCard,
  DocumentEmptyState,
  sorts,
} from '@/pages/documents/list';
import {
  index as documentIndex,
  category as documentCategory,
} from '@/routes/documents';
import type { Document } from '@/types/document';
import type { PageProps } from '@/types/category';

export default function DocumentCategoryPage() {
  const {
    seo,
    items: documents,
    category,
    categories,
    filters,
  } = usePage<PageProps<Document>>().props;
  const { t, tChoice } = useLaravelReactI18n();

  const sortItems = sorts.map((sort) => ({ ...sort, label: t(sort.label) }));

  function handleSortBy(value: string | null) {
    router.get(
      documentCategory(category.slug),
      { sort_by: value },
      {
        only: ['items', 'filters'],
        preserveState: true,
        preserveScroll: true,
        preserveUrl: true,
        replace: true,
        reset: ['items'],
      },
    );
  }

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

      <section className="bg-primary relative isolate overflow-hidden border-b bg-[url(../images/documents.webp)] bg-cover bg-center py-12 bg-blend-luminosity before:absolute before:inset-0 before:-z-10 before:bg-black/60 lg:py-16">
        <div className="relative mx-auto max-w-(--breakpoint-xl) px-4 sm:px-6 lg:px-8">
          <Breadcrumb className="mb-6">
            <BreadcrumbList className="text-white/75">
              <BreadcrumbItem>
                <BreadcrumbLink
                  className="hover:text-white"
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
                  className="hover:text-white"
                  render={
                    <Link href={documentIndex()} className="relative">
                      {t('portal.documents.title')}
                    </Link>
                  }
                />
              </BreadcrumbItem>
              <BreadcrumbSeparator />
              <BreadcrumbItem>
                <BreadcrumbPage className="text-white">
                  {category.name}
                </BreadcrumbPage>
              </BreadcrumbItem>
            </BreadcrumbList>
          </Breadcrumb>

          <div className="mx-auto max-w-3xl text-center">
            <span className="mb-2 block text-sm font-medium tracking-wide text-white/80 uppercase">
              {t('portal.common.category')}
            </span>

            <h1 className="mb-4 text-4xl font-medium tracking-tight text-white">
              {category.name}
            </h1>

            <p className="mt-0 text-xl text-white/80 md:text-2xl">
              {category.description}
            </p>

            <p className="mt-4 text-sm text-white/80">
              {tChoice('portal.documents.count', documents.meta.total)}
            </p>
          </div>
        </div>
      </section>

      <section className="bg-muted/40 py-12 lg:py-16">
        <div className="mx-auto flex max-w-(--breakpoint-xl) flex-col items-start gap-12 px-4 py-10 sm:px-6 lg:flex-row lg:px-8 lg:py-16">
          <div className="m-0 block h-auto w-full p-0">
            <div className="flex items-center justify-between gap-4">
              <h2 className="truncate text-[1.5rem] font-semibold tracking-tight">
                {t('portal.documents.title')}
              </h2>

              {documents.data.length > 0 && (
                <Select
                  items={sortItems}
                  value={filters.sort_by || sorts[0].value}
                  onValueChange={handleSortBy}
                >
                  <SelectTrigger className="w-full max-w-[180px]">
                    <SelectValue placeholder={t('portal.common.sort_by')} />
                  </SelectTrigger>
                  <SelectContent alignItemWithTrigger={false}>
                    <SelectGroup>
                      <SelectLabel>{t('portal.common.sort_by')}</SelectLabel>
                      {sortItems.map((sort) => (
                        <SelectItem key={sort.value} value={sort.value}>
                          {sort.label}
                        </SelectItem>
                      ))}
                    </SelectGroup>
                  </SelectContent>
                </Select>
              )}
            </div>

            {documents.data.length > 0 ? (
              <InfiniteScroll
                data="items"
                preserveUrl
                onlyNext
                manualAfter={3}
                next={({ loading, fetch, hasMore }) =>
                  hasMore && (
                    <div className="mt-16 flex items-center justify-between gap-4">
                      <Button
                        className="mx-auto"
                        size="lg"
                        variant="secondary"
                        onClick={fetch}
                        disabled={loading}
                      >
                        {loading && <Spinner data-icon="inline-start" />}
                        {t('portal.documents.load_more')}
                      </Button>
                    </div>
                  )
                }
              >
                <div className="mt-4 grid auto-rows-fr gap-8 md:grid-cols-2 lg:grid-cols-3">
                  {documents.data.map((document) => (
                    <DocumentCard key={document.id} document={document} />
                  ))}
                </div>
              </InfiniteScroll>
            ) : (
              <DocumentEmptyState />
            )}
          </div>

          {categories.length > 0 && (
            <aside className="w-full shrink-0 lg:sticky lg:top-24 lg:max-w-80">
              <Card className="gap-4 p-6">
                <CardHeader className="p-0">
                  <CardTitle className="text-xl font-medium tracking-tight">
                    {t('portal.common.categories')}
                  </CardTitle>
                </CardHeader>

                <CardContent className="p-0">
                  <ul className="mt-0 space-y-2">
                    {categories.map((category) => (
                      <li key={category.id}>
                        <CategoryItem category={category} />
                      </li>
                    ))}
                  </ul>
                </CardContent>
              </Card>
            </aside>
          )}
        </div>
      </section>
    </React.Fragment>
  );
}
