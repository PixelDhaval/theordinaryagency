The right CMS is the one your team will actually use. For most businesses that means WordPress if you want a familiar editor and a large plugin ecosystem, a custom admin if your content is structured and specific to your business, and a headless CMS only when the same content has to feed a website, an app and other channels.

![Three ways to run a website: WordPress (editor, plugins, pages), a custom admin (form fields, template, page) and headless (content, API, site, app and screen).](/img/journal/how-to-choose-a-cms-for-a-business-website.svg)

## What does a CMS actually do?

A content management system (CMS) is the part of your website your team uses to change it. You add a page, publish a post, swap a photo or update a product without touching code. Visitors never see it, but your team sees it every week.

That's why we treat the editing screens as part of the design. A CMS that's hard to use doesn't get used, and a website nobody updates soon looks abandoned. Before you compare platforms, picture the person who will log in on a busy Tuesday to add a new product. The right choice is the one that makes their job quick and hard to get wrong.

There are three broad options. Each one is the right answer for some businesses and the wrong one for others.

## When is WordPress the right choice?

WordPress is the default for good reasons. The editor is familiar to a lot of people, thousands of plugins add features, and plenty of developers know it. For a marketing site with many pages, or a business that publishes articles every week, it's often the quickest way to get a site your team can run.

The trade-off is upkeep. WordPress is as secure as its maintenance. Every plugin needs updates, and plugins from different authors don't always work well together. Page builders also give editors enough freedom to break a layout by accident.

WordPress fits best when:

- Your content is mostly pages and articles
- Your team already knows it
- You have someone, in-house or on a plan, to keep plugins and core updated

If that upkeep isn't realistic for you, look at the next option.

## When does a custom admin make more sense?

A custom admin is built around your content, not around generic pages. It makes the most sense when your content is structured: projects with the same set of facts, products with spec sheets, locations with the same details.

[Skrutim Infra](/work/skrutim), a construction company in Ahmedabad, is a good example. Their website has 61 project pages, 19 ongoing and 42 completed. Each one has quick facts, an overview and specifications, and the project lists can be searched, filtered and sorted. In a page builder, every new project would mean designing a page. In their Filament admin, it's a form: fill in the fields, add the photos, publish. The layout looks after itself.

We've used the same approach for very different businesses. [Nikkzyan](/work/nikkzyan), a filmmaker, adds new reels from an admin, so new work goes live without a developer. [Globelink](/work/globelink), a port logistics company, publishes practical articles that visitors can filter by topic.

The trade-offs are real, too. There's no plugin marketplace, so every feature is built for you. You own the code, but new features need a developer. For structured content, that's usually a good deal: fewer moving parts, nothing to update every week, and an editing screen with only the fields your team needs.

We build custom admins with Laravel and Filament. It's the same setup that runs the journal you're reading now.

## When do you need a headless CMS?

A headless CMS stores your content separately from any website and delivers it through an API. The same product description can then appear on your website, in a mobile app and on a screen in a showroom.

That flexibility costs more. There are more systems to build and host, previews are harder to set up, and the build takes longer. If your content only needs to appear on one website, you probably don't need headless. It earns its cost when you genuinely publish the same content in several places.

## What about Shopify and other hosted platforms?

For online stores, the platform is often the CMS. When we built [Noor Te Nakhra's store](/work/noor-te-nakhra), we designed a custom Shopify theme. Their team still manages products and collections in Shopify's own admin, which is built for exactly that job. If you mainly sell products online, choose the store platform first. Our [e-commerce development](/services/ecommerce-development) page explains how we decide.

## Five questions that decide it

Answer these before you compare features. They usually make the choice obvious.

1. **Who will edit the site, and how often?** One person updating a few pages a month needs something simple. A marketing team publishing every week needs drafts, roles and scheduling.
2. **Is your content mostly pages, or structured records?** Pages and articles suit WordPress. Products, projects and listings with the same fields suit a custom admin.
3. **Does the content need to appear anywhere else?** If it feeds an app or other channels, consider headless. If not, don't pay for it.
4. **Who will look after updates and security?** If nobody will, avoid a setup that depends on weekly plugin updates.
5. **What does the site need to connect to?** Forms, a CRM, an ERP or WhatsApp all affect the choice. Some connections are easier in custom code.

## What should a good editing experience include?

Whichever CMS you choose, check for these before you sign off:

- Clear field labels and sensible defaults, so editors know what goes where
- Image cropping that can't break the layout
- A preview before anything goes live
- Drafts and scheduled publishing
- SEO fields (title, description, social image and a noindex switch) next to the content, not hidden in a settings screen
- Roles, so not everyone can delete everything
- A short written guide your team can come back to

## Common questions

### Can we switch to a different CMS later?

Yes. Pages, posts and media can be moved, and old URLs can be redirected to the new ones so your search rankings carry across. Structured content is easier to move than pages built in a visual page builder.

### Is a custom CMS more expensive?

It usually costs more to build than a WordPress theme. It can cost less to run, because there are no plugin licences and fewer updates. The honest answer depends on your content, which is why we give a fixed quote after a short call.

### Can my team really update the site without a developer?

Yes. Text, images, pages, posts, products and SEO fields are all editable without code. New layouts, beyond the templates designed for your site, are still developer work.

## Where to start

Write down what your team publishes today and who publishes it, then run through the five questions above. If you'd like a second opinion, our [CMS website development](/services/cms-website-development) page explains how we build each option, and you can [tell us what you publish](/contact). We'll recommend one, and we'll say so if a simpler setup will do.
