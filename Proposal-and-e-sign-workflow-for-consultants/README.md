# Pactwing

A WordPress theme and companion plugin for consultants who draft proposals, request a typed signature and follow client activity.

[Open the local site](http://localhost/wordpress-templates/Proposal-and-e-sign-workflow-for-consultants/) · [Pricing](http://localhost/wordpress-templates/Proposal-and-e-sign-workflow-for-consultants/pricing/) · [Compare with PDFs](http://localhost/wordpress-templates/Proposal-and-e-sign-workflow-for-consultants/compare/) · [Workspace](http://localhost/wordpress-templates/Proposal-and-e-sign-workflow-for-consultants/workspace/)

## Install on another WordPress site

1. Use PHP 8.1 or later with MySQL or MariaDB. Back up the site before deployment. This template is intended for a dedicated WordPress install.
2. Install and activate `wp-content/plugins/pactwing-flow` first, then activate `wp-content/themes/pactwing`. The two ZIPs in `packages` are ready for the WordPress upload screens.
3. The plugin creates two prefixed database tables and adds pages at `pricing`, `compare`, `signup`, `login`, `join`, `sign` and `workspace`. Keep those slugs available. The theme controls their front-end views and the front page. Use Settings → Permalinks to save your preferred link structure.
4. Configure a real administrator email and WordPress email delivery for password resets. Require HTTPS and exclude all account, workspace, signing and invitation pages from caching and analytics that log URLs. The local WampServer configuration is for development only.

## Try the workflow

- Select **Watch demo** for an interactive sample. Demo data never enters the live workspace.
- Sign up to get your own workspace. The plugin enables its signup form for new subscriber accounts. Use **Team** to rename the workspace, generate an email-specific invitation, change access or switch workspaces. Share invitations privately. They expire after seven days.
- Owners manage members and subscriptions. Editors and owners can draft, edit, delete drafts, duplicate proposals and generate signing links. Viewers can read proposals and activity. Each account has its own unread count.
- Save a draft, review it and choose **Create signing link**. Copy the link into a message or open the email draft in your mail application. No automatic delivery is attempted. Unsigned links expire after 30 days. Withdraw a link to revoke it before signing. A new version requires a new draft.
- Test the client experience in a separate signed-out browser. Enter the recipient email, type a name and check the consent box. The signed record is locked in the application. Both parties can use the browser print dialog to save a PDF. Keep the link private, including after signature. Signed links remain available while the record and site signing salts are retained.
- Alerts record link creation, first opening and signing. Link previews can count as an open. This MVP checks the private link and email match. It does not verify the signer's identity independently or provide an external certificate. Assess identity, evidence retention and signature requirements before handling real agreements.

## Subscription settings

Starter includes 5 links and 3 seats. Studio includes 50 links and 10 seats for USD 19 per month. Agency includes 250 links and 30 seats for USD 49 per month. These are editable example prices in `wp-content/plugins/pactwing-flow/subscriptions.php`. A link consumes its monthly allowance even if later withdrawn. Monthly usage resets at midnight UTC on the first day.

The owner requests a change in **Billing**. A site administrator confirms the paid period under **Tools → Pactwing** after separate payment. Paid periods expire back to Starter unless renewed. There is no payment gateway or automatic charge. A provider integration can call `pw_grant_period($owner_id, $plan_name, $unix_expiry)` from a verified server-side payment event. Existing members keep access when a period ends. Seat limits apply to new joins.

## Local development

The local database is `wp_pactwing`. Configuration, uploads, generated credentials and database contents are excluded from the packages. Back up the WordPress tables, files and site salts together to retain working signing links. See [asset credits and generation prompt](wp-content/themes/pactwing/CREDITS.md).
