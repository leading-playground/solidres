# Explore Solidres Core in Joomla 6

Stay Lab is an independent hotel booking demo. Everything runs in your browser. Use sample details only.

1. Start in **Property Manager**. Open **Sunflower Beach Resort** to inspect its settings.
2. Choose **Site** in the Playground toolbar. Pick a future check-in date and a check-out two nights later. Select **Search** to see room availability.
3. Try **Chestnut Boutique Hotel** or **Aurora Lodge** in the site menu. Return through **Admin**. To discard local changes, choose **Reset site** beside Admin and confirm.

## How the example works

The [deployment recipe](deploys/solidres.json) installs [Solidres Core 4.10.0](https://www.solidres.com/download/show-all-downloads/solidres/solidres-4-10-0) and a [small installer](installer/script.php). The installer calls Solidres’s own sample importer during a fresh CLI build. The supplied data includes 20 properties, 55 room types, rates and reservations. Sample dates are relative to the build date.

The installer adds a [local photo](installer/README.md) for each featured property and its rooms, enables Simple Gallery, moves the menu to the header and unpublishes the sample sidebar login and breadcrumbs. [Cassiopeia CSS](installer/user.css) styles the public site.

The recipe opens Solidres administration and sets the public home page separately. The [site profile](playground.json) skips the countdown and puts the confirmed reset button beside Admin. The [theme](theme.css) displays Joomla’s animated logo during startup. The header icon comes from the Solidres Core package.

To rebuild the sample installer, run `bash site/installer/build.sh` with Info-ZIP installed. Update its ZIP URL and SHA-256 together in the recipe. Keep the installer after Solidres Core and verify the three menu destinations whenever you update the sample data.

## Local preview

![Administrator on a fresh launch](screenshots/admin.png)

![Public home page after selecting Site](screenshots/site.png)

## Publish this fork

1. Keep the changes on `main` inside `site/`. Leave the root README and upstream workflows unchanged.
2. Set **Settings → Pages → Source** to **GitHub Actions**. Set the custom domain and wait for **Enforce HTTPS**. Keep Actions disabled until the domain is ready.
3. Use the organisation variable `PLAYGROUND_FORK_PAGES=true`. Check that the [published engine](https://playground.joomengine.org/src/site-features.mjs) includes the `immediate` and `toolbarReset` settings from [Playground #36](https://github.com/joomengine/playground/pull/36).
4. Enable **Publish fork playground**. Choose **Run workflow** on `main` for the first deployment. Open the URL under **Settings → Pages** after both jobs pass.

The four-hour check picks up a newly published Playground engine. The demo's installer versions stay pinned. To update an extension, verify the latest stable Joomla 6 package, replace the URL and SHA-256 together, and test the administrator and public pages with the compatibility plugin off. Existing local data stays in the browser until you confirm a reset.

[How to customise the site folder](https://github.com/joomengine/playground/blob/main/docs/fork-playground.md)
