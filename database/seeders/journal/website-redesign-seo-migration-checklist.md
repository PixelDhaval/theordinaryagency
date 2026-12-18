You keep your Google rankings through a redesign by keeping or redirecting every URL that matters, carrying across the content that ranks, and watching Search Console closely after launch. Most of the risk sits in two places: URLs that change without a redirect, and useful pages that quietly disappear in the new design.

![A redirect map: old URLs point to their new equivalents with 301 redirects. An old URL without a redirect ends in a 404 and loses its links and history.](/img/journal/website-redesign-seo-migration-checklist.svg)

## Why do rankings drop after a redesign?

Google ranks pages, not whole websites. Each page builds up its own history: the searches it shows up for, the links pointing to it, and how people respond to it. A redesign can break that history in a few common ways:

- **URLs change without a redirect.** The old address returns a "page not found" error, and the links and history pointing to it lead nowhere.
- **Content is cut.** A long, useful page becomes a short, pretty one, and it stops answering the searches it used to rank for.
- **Titles and headings change.** New wording can drop the terms people actually search.
- **The staging block goes live.** A test site is usually hidden from search engines. If that setting survives launch, the new site can drop out of Google.
- **Internal links break.** Menus and in-page links point to old addresses or to pages that no longer exist.

None of these is about design. They're all about planning, and every one can be avoided with a checklist.

## Before you build: what should you record?

Take a snapshot of what the current site does well before anyone changes it.

1. **List every URL.** Start with your XML sitemap, then crawl the site to find pages the sitemap misses. [Screaming Frog's](https://www.screamingfrog.co.uk/seo-spider/) free version crawls up to 500 URLs, which covers most business sites.
2. **Find the pages that matter.** In Google Search Console, open the Performance report, switch to Pages and export the list for the longest period available. These pages bring in your search traffic.
3. **Note which pages have links.** Search Console's Links report shows the pages other websites link to. Those links are worth protecting.
4. **Record titles, descriptions and headings** for your top pages, so you can compare them with the new versions.
5. **Benchmark the numbers.** Note organic clicks, top search terms, enquiries and page speed. You'll need them to judge the launch.

## During the build: how do you protect what ranks?

### Keep URLs where you can

The safest redirect is the one you don't need. If a page keeps its job on the new site, keep its address. Change URLs only when there's a real reason, such as an old structure that no longer makes sense.

### Build a redirect map

For every URL that does change, write down its closest new equivalent in a simple spreadsheet: old address in one column, new address in the next. Set these up as 301 (permanent) redirects. Google's documentation describes a 301 as a strong signal that the new page should replace the old one.

Don't send everything to the home page. A product page should redirect to the same product, or to its category if the product is gone. Google may treat a redirect to an unrelated page as a dead end. If a page has no sensible equivalent and nobody visits it, letting it return a 404 is fine.

### Carry across the content that ranks

Improve your best pages, but don't strip them. If a page ranks because it answers a question in detail, the new version should answer it at least as well. Keep the useful text and FAQs, then improve the layout around them.

### Keep titles and descriptions unless you're improving them

Bring the page titles and meta descriptions from your top pages across to the new site. Rewrite them only when the new wording is clearly better for the searches that page serves.

### Hide the test site properly

Keep the staging site behind a password or a noindex setting while you build. Add "remove it" to your launch checklist straight away.

## On launch day: what should you check?

- **Test the redirects.** Check a sample from your redirect map, including your top pages. Each old URL should go straight to its new page in one step, not through a chain.
- **Remove any staging blocks.** Check that robots.txt allows crawling and that no live page carries a noindex tag by mistake.
- **Submit the new XML sitemap** in Search Console.
- **Check canonical tags.** They should point to the live addresses, not to the staging site.
- **Test forms and tracking.** Send a test enquiry through every form, and check that analytics records visits and conversions.
- **Moving domains?** Use the Change of Address tool in Search Console as well as the redirects.

## After launch: what should you watch?

Give it time, and look closely. Google's guide to site moves notes that a medium-sized website can take a few weeks for most pages to move in its index, and larger sites take longer. Some movement in rankings during that period is normal.

For the first month, check these every week:

- **The Pages report** in Search Console for new "not found (404)" errors. Add redirects for any old URL that still gets visits or has links.
- **The Performance report**, compared with your benchmark. Look at your top pages one by one, not just the total.
- **Enquiries.** Rankings are a means to an end. If enquiries hold steady or rise, the launch did its job.

Then leave the redirects in place. Google recommends keeping them for as long as possible, generally at least a year. There's rarely a good reason to remove them at all.

The details are in Google's own guides to [site moves with URL changes](https://developers.google.com/search/docs/crawling-indexing/site-move-with-url-changes) and [redirects](https://developers.google.com/search/docs/crawling-indexing/301-redirects).

## The checklist, in one place

Before:

- Crawl and list every URL
- Export top pages from Search Console
- Note pages with links from other sites
- Record titles, descriptions and headings
- Benchmark traffic, enquiries and speed

During:

- Keep URLs where possible
- Map every changed URL to its closest new page with a 301
- Carry across content that ranks
- Hide the staging site

Launch day:

- Test redirects and remove staging blocks
- Submit the new sitemap
- Check canonicals, forms and tracking

After:

- Check Search Console weekly for a month
- Fix new 404s with redirects
- Keep redirects for at least a year

## Common questions

### Will a redesign always cost us rankings?

No. A redesign that keeps URLs, redirects the rest and carries over strong content often holds its rankings, and better speed and structure can improve them. Drops usually come from skipped steps, not from the redesign itself.

### Should we redirect old pages to the home page?

Only if the home page genuinely replaces them, which is rare. Redirect each old page to its closest equivalent. Pages with no equivalent and no traffic can be left as 404s.

### How long should redirects stay in place?

Google recommends at least a year. Leaving them in place for good costs almost nothing and protects old links.

## Planning a redesign?

When we rebuild a site, we keep URLs where possible and set up 301 redirects where they change, and every site we build ships with editable titles, descriptions and an XML sitemap. See our [SEO service](/services/seo) for ongoing search work, our [CMS website development](/services/cms-website-development) page for content migration, or [tell us about your site](/contact).
