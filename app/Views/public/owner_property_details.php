<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Property Details</title>
    <link rel="stylesheet" href="<?= base_url('public/asset/css/owner.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/asset/css/transaction-modal.css') ?>">
    <style>
        body {
            background: var(--bg-primary, #f7f9fc);
            color: var(--text-primary, #1f2937);
        }

        .container {
            max-width: 1100px;
            margin: 24px auto;
            padding: 0 16px;
        }

        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, .04);
        }

        .card+.card {
            margin-top: 16px;
        }

        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid #eef2f7;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-weight: 700;
            font-size: 18px;
        }

        .card-body {
            padding: 20px;
        }

        .muted {
            color: #6b7280;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 16px;
        }

        .col-4 {
            grid-column: span 4;
        }

        .col-8 {
            grid-column: span 8;
        }

        .col-6 {
            grid-column: span 6;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 12px;
            background: #eef2ff;
            color: #3730a3;
        }

        .kv {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 8px 16px;
        }

        .kv .k {
            color: #6b7280;
        }

        .thumbs {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 12px;
        }

        .thumb {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
            aspect-ratio: 4/3;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .back {
            text-decoration: none;
            color: #2563eb;
            font-weight: 600;
        }

        .pill {
            padding: 6px 10px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: #fff;
        }

        .stat {
            display: flex;
            gap: 10px;
            align-items: center;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px 12px;
        }

        .stat .num {
            font-weight: 700;
        }

        @media (max-width: 900px) {

            .col-4,
            .col-8,
            .col-6 {
                grid-column: span 12;
            }

            .kv {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Property Details</div>
                <a href="<?= base_url(esc($backTo ?? 'public/owner')) ?>" class="back">← Back to Dashboard</a>
            </div>
            <div class="card-body">
                <?php $p = $property ?? []; ?>
                <div class="grid">
                    <div class="col-8">
                        <div class="kv">
                            <div class="k">Tax Declaration No</div>
                            <div class="v"><?= esc($p['tax_declaration_no'] ?? '—') ?></div>
                            <div class="k">Title Number</div>
                            <div class="v"><?= esc($p['title_number'] ?? '—') ?></div>
                            <div class="k">Property Type</div>
                            <div class="v"><span class="badge"><?= esc(ucfirst($p['property_type'] ?? 'n/a')) ?></span></div>
                            <div class="k">Classification</div>
                            <div class="v"><?= esc($p['property_classification'] ?? '—') ?></div>
                            <div class="k">Address</div>
                            <div class="v"><?= esc($p['full_address'] ?? (($p['street'] ?? '') . ', Brgy. ' . ($p['barangay'] ?? ''))) ?></div>
                            <div class="k">Land Area (sq.m)</div>
                            <div class="v"><?= esc($p['land_area'] ?? '—') ?></div>
                            <div class="k">Floor Area (sq.m)</div>
                            <div class="v"><?= esc($p['floor_area'] ?? '—') ?></div>
                            <div class="k">Year Constructed</div>
                            <div class="v"><?= esc($p['year_constructed'] ?? '—') ?></div>
                            <div class="k">Status</div>
                            <div class="v"><?= esc($p['status'] ?? '—') ?></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat">
                            <div>Total Images</div>
                            <div class="num"><?= esc($imageStats['total_images'] ?? 0) ?></div>
                        </div>
                        <div class="stat" style="margin-top:8px;">
                            <div>Approved</div>
                            <div class="num"><?= esc($imageStats['approved_images'] ?? 0) ?></div>
                        </div>
                        <div class="stat" style="margin-top:8px;">
                            <div>Pending</div>
                            <div class="num"><?= esc($imageStats['pending_images'] ?? 0) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">Latest Assessment</div>
                <?php if (!empty($assessment)): ?>
                    <span class="pill">Status: <?= esc($assessment['status']) ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (!empty($assessment)): ?>
                    <div class="kv">
                        <div class="k">Assessment No</div>
                        <div class="v"><?= esc($assessment['assessment_number'] ?? '—') ?></div>
                        <div class="k">Type</div>
                        <div class="v"><?= esc(ucfirst($assessment['assessment_type'] ?? '—')) ?></div>
                        <div class="k">Assessment Date</div>
                        <div class="v"><?= esc($assessment['assessment_date'] ?? '—') ?></div>
                        <div class="k">Market Value</div>
                        <div class="v"><?= number_format((float)($assessment['market_value'] ?? 0), 2) ?></div>
                        <div class="k">Assessed Value</div>
                        <div class="v"><?= number_format((float)($assessment['assessed_value'] ?? 0), 2) ?></div>
                        <div class="k">Land Value</div>
                        <div class="v"><?= number_format((float)($assessment['land_value'] ?? 0), 2) ?></div>
                        <div class="k">Total Value</div>
                        <div class="v"><?= number_format((float)($assessment['total_value'] ?? 0), 2) ?></div>
                        <div class="k">Tax Amount</div>
                        <div class="v"><?= number_format((float)($assessment['tax_amount'] ?? 0), 2) ?></div>
                        <div class="k">Effectivity Year</div>
                        <div class="v"><?= esc($assessment['effectivity_year'] ?? '—') ?></div>
                        <div class="k">Assessor</div>
                        <div class="v"><?= esc(($assessment['firstname'] ?? '') . ' ' . ($assessment['lastname'] ?? '')) ?></div>
                    </div>
                <?php else: ?>
                    <div class="muted">No assessment found for this property.</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">Property Images</div>
            </div>
            <div class="card-body">
                <?php if (!empty($approvedImages)): ?>
                    <div class="thumbs">
                        <?php foreach ($approvedImages as $img): ?>
                            <div class="thumb">
                                <img src="<?= base_url(esc($img['image_path'])) ?>" alt="Property image" />
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php elseif (!empty($images)): ?>
                    <div class="muted">Images are pending approval.</div>
                    <div class="thumbs" style="margin-top:10px;">
                        <?php foreach ($images as $img): ?>
                            <div class="thumb">
                                <img src="<?= base_url(esc($img['image_path'])) ?>" alt="Property image" />
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="muted">No images uploaded yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>