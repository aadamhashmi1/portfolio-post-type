# Portfolio Post Type

Registers a “Portfolio” custom post type with two taxonomies (Project Type, Technology Used) and secure custom fields (Project URL, Client Name, Completion Date). Includes a fallback single template and minimal CSS.

## Installation
1. Zip the `portfolio-post-type` folder.
2. Upload via Plugins → Add New → Upload Plugin, then Activate.
3. Go to Portfolio → Add New to create items.

## Fields & Taxonomies
- Custom Fields: Project URL, Client Name, Completion Date (YYYY-MM-DD)
- Taxonomies: Project Type (hierarchical), Technology Used (non-hierarchical)

## Templates
- The plugin provides a fallback `templates/single-portfolio.php`.
- To customize, copy it into your theme root as `single-portfolio.php`.

## Screenshots (for submission)
- Admin CPT: Sidebar shows “Portfolio”, plus taxonomies boxes in edit screen.
- Front-end: Open a published Portfolio item using its permalink.

## Notes
- Permalinks: On first install, permalinks are flushed automatically.
- Gutenberg: CPT and taxonomies are REST-enabled>