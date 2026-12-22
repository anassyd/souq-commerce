# صور المنتجات بـ Gemini

## الخطوات

1. افتح Gemini واختار توليد الصور.
2. **ابدأ كل صورة بـ«الستايل الثابت» اللي تحت**، وبعده سطر المنتج. لو الستايل اتغيّر من صورة للتانية، الصور مش هتبقى شبه بعض.
3. احفظ كل صورة باسم المنتج اللي جنبه بالظبط، مثلًا `velvet-chesterfield-sofa.png`. ينفع png أو jpg أو webp.
4. حط كل الصور في الفولدر ده: `backend/database/data/images/`
5. لو صورة طلعت فيها حاجة غلط (مثلًا رجل ناقصة، أو كلام مكتوب، أو حاجات زيادة)، ولّدها تاني.
6. لما تخلص قولّي، وأنا هشيل الخلفيات وأربط الصور بالمنتجات.

ملاحظة: الصور دي للديمو بس. لما تجيب منتجاتك الحقيقية، لازم صورها تبقى للقطعة نفسها اللي العميل هيستلمها.

---

## الستايل الثابت (حطه في أول كل prompt)

```
Professional furniture catalogue product photo. Single product only, centered, the whole product fully visible with generous empty margin around it. Seamless pure white background (#FFFFFF), no floor line, no room, no props unless listed. Soft diffused studio lighting from the upper left, gentle soft contact shadow under the product. Camera at a three-quarter front view, slightly above eye level (about 15 degrees down). Photorealistic, high detail, true-to-life materials, 85mm lens look, square 1:1 image. Warm modern luxury style, colour palette of forest green, mustard, cream and walnut wood. No text, no logo, no watermark.
```

---

## المنتجات

| اسم الملف | سطر المنتج (بعد الستايل الثابت) |
| --- | --- |
| **كنب** | |
| `velvet-chesterfield-sofa` | Product: a three-seat Chesterfield sofa in emerald green velvet, deep button tufting, rolled arms, short dark walnut bun feet. |
| `curved-boucle-sofa` | Product: a curved three-seat sofa in cream bouclé fabric, low rounded silhouette, light oak plinth base. |
| `mustard-mid-century-sofa` | Product: a two-seat mid-century sofa in mustard yellow velvet, button-tufted back cushions, tapered walnut legs. |
| `sage-corner-sofa` | Product: an L-shaped modular corner sofa in sage green linen, deep seat cushions, slim black metal legs. |
| **كراسي مفردة وبوفات** | |
| `mustard-wingback-chair` | Product: a tufted wingback lounge armchair in mustard velvet with splayed walnut legs. |
| `green-shell-chair` | Product: a shell-shaped accent chair with a channel-tufted back in forest green velvet, slim brass legs. |
| `boucle-lounge-chair` | Product: a rounded lounge armchair in cream bouclé fabric with short oak legs. |
| `olive-velvet-ottoman` | Product: a round pouf ottoman in olive green velvet with a thin brass base ring. |
| **طاولات قهوة وجانبية** | |
| `travertine-oval-coffee-table` | Product: an oval coffee table with a travertine stone top and a solid walnut base. |
| `oak-shelf-coffee-table` | Product: a rounded-rectangle oak coffee table with an open lower shelf and black tapered legs. |
| `marble-side-table` | Product: a round side table with a white marble top and a brass pedestal base. |
| `walnut-nesting-tables` | Product: a set of two round nesting side tables, walnut tops and thin brass legs. |
| **وحدات تلفزيون وبوفيهات** | |
| `walnut-fluted-tv-unit` | Product: a long low TV console in walnut wood with fluted doors and small brass handles. |
| `green-lacquer-sideboard` | Product: a sideboard in glossy forest green lacquer with brass legs and brass handles. |
| **مكاتب ومكتبات** | |
| `walnut-writing-desk` | Product: a walnut writing desk with two drawers, brass pulls and tapered legs. |
| `cognac-office-chair` | Product: an executive office chair in cognac brown leather on a five-star swivel base. |
| `oak-metal-bookshelf` | Product: a tall open bookshelf with oak shelves and a black metal frame, empty shelves. |
| **إضاءة وثريات** | |
| `rattan-pendant-light` | Product: a woven rattan dome pendant light hanging from a thin black cord. |
| `green-brass-desk-lamp` | Product: a table lamp with a green metal cone shade and an antique brass adjustable arm. |
| `brass-arc-floor-lamp` | Product: an arc floor lamp in antique brass with a white dome shade and a round marble base. |
| `concrete-pendant-trio` | Product: a set of three grey concrete pendant lights with small walnut tops, hanging at different heights from thin cords. |
| **ديكور ومرايات** | |
| `arched-brass-mirror` | Product: a tall arched wall mirror with a thin brass frame, standing upright, reflecting a plain light wall. |
| `ceramic-vase-trio` | Product: a set of three matte ceramic vases in cream, sage green and terracotta, different heights, grouped together. |
| `monstera-planter` | Product: a potted monstera plant in a white ceramic planter. |
| `leaf-cushion-pair` | Product: a pair of square throw cushions with a tropical leaf print in green and cream, one leaning on the other. |
| `brass-candle-holders` | Product: a set of three antique brass candle holders of different heights with cream candles. |

---

## صورة الواجهة (صورة واحدة كبيرة)

اسم الملف: `hero-living-set`

نفس الستايل الثابت، بس **غيّر** «Single product only» بالسطر ده:

```
A styled living room set shown together as one composition: the emerald green velvet Chesterfield sofa from before, two throw cushions with a tropical leaf print, and in front of it an oval travertine coffee table on a walnut base holding a small vase, two candles and a stack of books. Straight front view, slightly above eye level. Everything on seamless pure white background.
```

ولو عايز تغيّر لون الكنبة في الصورة الكبيرة، قولّي قبل ما تولّد، عشان أظبط ألوان التصميم عليها.
