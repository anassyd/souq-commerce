<?php

/*
| Demo furniture catalogue, imported by `php artisan store:import-demo`.
|
| Images are AI-generated demo shots (Gemini, prompts in docs/gemini-prompts.md),
| cut out to transparent WebP in database/data/images/cut/{slug}.webp.
| A product is imported only when its image exists, and a category with no
| imported product is hidden, so the catalogue grows as images are added.
| Replace these with photos of the real items before selling.
|
| Keys of `products` are the image slugs:
|   [category slug, name, description, price SAR, compare-at SAR or null, stock, size (W × D × H cm)]
*/

return [

    // slug => name, in menu order. Two groups: living room, then office & decor.
    'categories' => [
        'sofas' => 'Sofas',
        'armchairs' => 'Armchairs & Poufs',
        'tables' => 'Coffee & Side Tables',
        'tv-units' => 'TV Units & Sideboards',
        'office' => 'Desks & Bookcases',
        'lighting' => 'Lighting',
        'decor' => 'Decor & Mirrors',
    ],

    // The styled set shown in the homepage hero, if its image exists.
    'hero' => 'hero-living-set',

    'products' => [
        // Sofas
        'velvet-chesterfield-sofa' => ['sofas', 'Emerald Velvet Chesterfield Sofa', 'A three-seat sofa with deep button tufting and rolled arms, in emerald green velvet on dark walnut bun feet. A statement piece with quiet luxury.', 6890, 7990, 4, [228, 92, 76]],
        'curved-boucle-sofa' => ['sofas', 'Curved Bouclé Sofa', 'A three-seat sofa with soft rounded lines in cream bouclé, on a light oak plinth. Comfortable and made for modern living rooms.', 7450, null, 3, [240, 98, 74]],
        'mustard-mid-century-sofa' => ['sofas', 'Mustard Velvet Loveseat', 'A mid-century two-seater with buttoned back cushions in warm mustard velvet and tapered walnut legs. A bold touch of colour.', 4290, 4990, 6, [160, 85, 82]],
        'sage-corner-sofa' => ['sofas', 'Sage Linen Corner Sofa', 'A modular L-shaped sofa that adapts to your space, in sage green linen with deep seat cushions and slim black metal legs.', 8990, null, 2, [280, 220, 84]],

        // Armchairs & poufs
        'mustard-wingback-chair' => ['armchairs', 'Mustard Wingback Chair', 'A high-back lounge chair with side wings, tufted in mustard velvet on splayed walnut legs. Made for a reading corner.', 2190, 2590, 8, [78, 84, 104]],
        'green-shell-chair' => ['armchairs', 'Green Velvet Shell Chair', 'An accent chair with a channel-tufted shell back in deep green velvet, on slim brass legs.', 1890, null, 10, [80, 76, 82]],
        'boucle-lounge-chair' => ['armchairs', 'Bouclé Lounge Chair', 'A rounded lounge chair in soft cream bouclé on short oak legs.', 2390, null, 7, [82, 78, 72]],
        'olive-velvet-ottoman' => ['armchairs', 'Olive Velvet Pouf', 'A round pouf in olive velvet with a brass ring at the base. Extra seating or a footrest.', 690, 850, 14, [60, 60, 42]],

        // Coffee & side tables
        'travertine-oval-coffee-table' => ['tables', 'Travertine Oval Coffee Table', 'A natural travertine top on two fluted walnut bases. Stone and wood in a calm, solid piece.', 3490, null, 5, [120, 60, 38]],
        'oak-shelf-coffee-table' => ['tables', 'Oak Coffee Table with Shelf', 'A rounded oak coffee table with an open lower shelf and black legs.', 1390, 1690, 9, [110, 60, 42]],
        'marble-side-table' => ['tables', 'Marble & Brass Side Table', 'A round side table with a white marble top on a brass pedestal. Fits beside a sofa or a bed.', 990, null, 12, [45, 45, 55]],
        'walnut-nesting-tables' => ['tables', 'Walnut Nesting Tables (Set of 2)', 'Two round tables that tuck into each other, with walnut tops and slim brass legs.', 1290, null, 8, [55, 55, 50]],

        // TV units & sideboards
        'walnut-fluted-tv-unit' => ['tv-units', 'Fluted Walnut TV Unit', 'A long, low walnut TV console with fluted doors, small brass handles and plenty of storage.', 3290, 3790, 5, [200, 45, 50]],
        'green-lacquer-sideboard' => ['tv-units', 'Green Lacquer Sideboard', 'A sideboard in glossy deep green lacquer with brass handles and legs. Storage for the living or dining room.', 3990, null, 3, [160, 45, 80]],

        // Desks & bookcases
        'walnut-writing-desk' => ['office', 'Walnut Writing Desk', 'A walnut desk with two drawers, brass pulls and tapered legs. Made for working from home.', 2490, null, 6, [120, 60, 76]],
        'cognac-office-chair' => ['office', 'Cognac Leather Office Chair', 'An executive office chair in cognac leather on a five-star swivel base, with adjustable height.', 1790, 2090, 10, [66, 68, 118]],
        'oak-metal-bookshelf' => ['office', 'Oak & Metal Bookcase', 'A tall open bookcase with oak shelves in a black metal frame. For books and decor.', 1590, null, 7, [90, 35, 190]],

        // Lighting
        'rattan-pendant-light' => ['lighting', 'Rattan Pendant Light', 'A pendant light with a woven rattan dome on a thin black cord. Warm, diffused light.', 490, null, 18, [45, 45, 30]],
        'green-brass-desk-lamp' => ['lighting', 'Green & Brass Desk Lamp', 'A desk lamp with a green metal shade and an adjustable antique brass arm.', 390, 460, 20, [20, 40, 52]],
        'brass-arc-floor-lamp' => ['lighting', 'Brass Arc Floor Lamp', 'An arc floor lamp in antique brass with a white dome shade and a round marble base.', 1290, null, 6, [40, 150, 200]],
        'concrete-pendant-trio' => ['lighting', 'Concrete Pendant Lights (Set of 3)', 'Three grey concrete pendants with wooden tops, hung at different heights over a dining table or kitchen island.', 890, null, 9, [60, 20, 120]],

        // Decor & mirrors
        'arched-brass-mirror' => ['decor', 'Arched Brass Mirror', 'A tall arched mirror with a thin brass frame, to hang or lean against the wall.', 1190, 1390, 8, [80, 3, 180]],
        'ceramic-vase-trio' => ['decor', 'Ceramic Vases (Set of 3)', 'Three matte ceramic vases in cream, sage and terracotta, in different heights.', 290, null, 25, [30, 15, 35]],
        'monstera-planter' => ['decor', 'Monstera in Ceramic Planter', 'A natural-looking artificial monstera in a white ceramic planter.', 350, null, 15, [60, 60, 110]],
        'leaf-cushion-pair' => ['decor', 'Leaf Print Cushions (Pair)', 'Two square cushions with a tropical leaf print in green and cream.', 190, 240, 30, [45, 12, 45]],
        'brass-candle-holders' => ['decor', 'Brass Candle Holders (Set of 3)', 'Three antique brass candle holders in different heights, with cream candles.', 260, null, 22, [20, 10, 30]],
    ],
];
