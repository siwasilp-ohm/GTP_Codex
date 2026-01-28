<?php
$mysqlConfig = [
    'host' => 'localhost',
    'database' => 'budget_planner',
    'user' => 'budget_admin',
    'password' => '********',
];

$summaryCards = [
    [
        'title' => 'งบตั้งต้นรวม (Planned)',
        'value' => '฿ 2,400,000',
        'status' => 'Baseline v2.1',
        'badge' => 'info',
        'badgeText' => 'เสถียร',
    ],
    [
        'title' => 'ผูกพัน/รอจ่าย (Committed)',
        'value' => '฿ 1,120,000',
        'status' => 'คิดเป็น 47%',
        'badge' => 'warning',
        'badgeText' => 'ติดตาม',
    ],
    [
        'title' => 'จ่ายจริง (Actual)',
        'value' => '฿ 840,000',
        'status' => 'คิดเป็น 35%',
        'badge' => 'success',
        'badgeText' => 'ตามแผน',
    ],
    [
        'title' => 'คงเหลือ (Remaining)',
        'value' => '฿ 1,280,000',
        'status' => 'เหลือ 53%',
        'badge' => 'success',
        'badgeText' => 'ปลอดภัย',
    ],
    [
        'title' => 'Burn เดือนนี้',
        'value' => '฿ 180,000',
        'status' => 'เพิ่มขึ้น 8%',
        'badge' => 'warning',
        'badgeText' => 'เฝ้าระวัง',
    ],
    [
        'title' => 'รายการเสี่ยงเกินงบ',
        'value' => '4 รายการ',
        'status' => 'Threshold 80%',
        'badge' => 'danger',
        'badgeText' => 'ต้องแก้ไข',
    ],
];

$budgetCategories = [
    [
        'category' => 'วัสดุ/อุปกรณ์',
        'planned' => 1200000,
        'committed' => 560000,
        'actual' => 420000,
    ],
    [
        'category' => 'ดำเนินการ',
        'planned' => 780000,
        'committed' => 420000,
        'actual' => 310000,
    ],
    [
        'category' => 'บริหารโครงการ',
        'planned' => 420000,
        'committed' => 140000,
        'actual' => 110000,
    ],
];

$projects = [
    [
        'name' => 'ระบบ ERP หน่วยงานกลาง',
        'owner' => 'กองแผนงาน',
        'progress' => 72,
        'risk' => 'ต่ำ',
        'status' => 'กำลังดำเนินการ',
    ],
    [
        'name' => 'ปรับปรุงโครงสร้างเครือข่าย',
        'owner' => 'ฝ่ายเทคโนโลยี',
        'progress' => 48,
        'risk' => 'กลาง',
        'status' => 'รออนุมัติ',
    ],
    [
        'name' => 'จัดซื้อวัสดุครุภัณฑ์',
        'owner' => 'คลังพัสดุ',
        'progress' => 86,
        'risk' => 'ต่ำ',
        'status' => 'ใกล้เสร็จสิ้น',
    ],
];

$milestones = [
    [
        'date' => '5 ก.พ. 2567',
        'title' => 'ปิดรับข้อเสนอจัดซื้อ',
        'status' => 'กำลังเตรียม',
        'owner' => 'PMO',
    ],
    [
        'date' => '12 ก.พ. 2567',
        'title' => 'อนุมัติแผนงบประมาณกลางปี',
        'status' => 'รอผู้บริหาร',
        'owner' => 'Director',
    ],
    [
        'date' => '20 ก.พ. 2567',
        'title' => 'เซ็นสัญญาผู้ขายหลัก',
        'status' => 'กำหนดการ',
        'owner' => 'Procurement',
    ],
    [
        'date' => '28 ก.พ. 2567',
        'title' => 'ส่งรายงานความคืบหน้าไตรมาส 1',
        'status' => 'กำลังรวบรวม',
        'owner' => 'PM',
    ],
];

$activityFeed = [
    [
        'actor' => 'คุณกมล',
        'action' => 'ส่งคำขอซื้อวัสดุ 25,000฿',
        'meta' => 'WBS-1.2 · #CR-102',
        'time' => '10 นาทีที่แล้ว',
        'badge' => 'pending',
    ],
    [
        'actor' => 'Finance',
        'action' => 'บันทึกจ่าย INV-114 18,400฿',
        'meta' => 'หมวดดำเนินการ · #PAY-44',
        'time' => '1 ชม. ที่แล้ว',
        'badge' => 'paid',
    ],
    [
        'actor' => 'PM',
        'action' => 'อนุมัติคำขอ #CR-101',
        'meta' => 'วัสดุอุปกรณ์ · 120,000฿',
        'time' => '3 ชม. ที่แล้ว',
        'badge' => 'approved',
    ],
    [
        'actor' => 'System',
        'action' => 'อัปเดตสถานะผูกพันเป็น COMMIT',
        'meta' => 'โครงการ ERP',
        'time' => 'เมื่อวานนี้',
        'badge' => 'info',
    ],
];

$alerts = [
    [
        'title' => 'รออนุมัติ 6 รายการ (ของคุณ)',
        'detail' => 'คำขอจัดซื้อ >฿50,000 ต้องอนุมัติภายใน 2 วัน',
        'level' => 'warning',
    ],
    [
        'title' => 'ค่าใช้จ่ายดำเนินการเกินแผน 8%',
        'detail' => 'ตรวจสอบงบ Outsource ในเดือนนี้',
        'level' => 'danger',
    ],
    [
        'title' => 'เอกสารแนบไม่ครบ 3 รายการ',
        'detail' => 'ใบเสนอราคา/ใบกำกับยังไม่ครบ',
        'level' => 'info',
    ],
];

$timeline = [
    [
        'date' => 'สัปดาห์ที่ 1',
        'title' => 'สรุป TOR และแผนการจัดซื้อ',
        'detail' => 'ตรวจสอบรายการวัสดุอุปกรณ์และกำหนดวงเงิน',
        'chips' => ['วัสดุอุปกรณ์', 'อนุมัติ'],
    ],
    [
        'date' => 'สัปดาห์ที่ 2',
        'title' => 'เปิด TOR และรับข้อเสนอ',
        'detail' => 'เชิญผู้รับเหมาประเมินราคาและกำหนดเงื่อนไข',
        'chips' => ['ดำเนินการ', 'จัดซื้อ'],
    ],
    [
        'date' => 'สัปดาห์ที่ 3',
        'title' => 'จัดทำแผนการใช้จ่ายรายเดือน',
        'detail' => 'แบ่งงบประมาณตามกิจกรรมโครงการหลัก',
        'chips' => ['บริหารโครงการ', 'การเงิน'],
    ],
    [
        'date' => 'สัปดาห์ที่ 4',
        'title' => 'รายงานผลต่อคณะกรรมการ',
        'detail' => 'สรุปตัวชี้วัดการใช้จ่ายและความเสี่ยง',
        'chips' => ['รายงาน', 'ติดตาม'],
    ],
];

$spendingTrend = [
    ['month' => 'ต.ค.', 'planned' => 200000, 'actual' => 180000],
    ['month' => 'พ.ย.', 'planned' => 220000, 'actual' => 205000],
    ['month' => 'ธ.ค.', 'planned' => 240000, 'actual' => 210000],
    ['month' => 'ม.ค.', 'planned' => 260000, 'actual' => 240000],
    ['month' => 'ก.พ.', 'planned' => 280000, 'actual' => 190000],
    ['month' => 'มี.ค.', 'planned' => 300000, 'actual' => 150000],
];

function formatBaht(int $value): string
{
    return '฿ ' . number_format($value);
}

function percentUsed(int $planned, int $actual): int
{
    if ($planned === 0) {
        return 0;
    }

    return (int) round(($actual / $planned) * 100);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Plan Dashboard</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="dashboard">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-icon">BP</div>
                <div>
                    <strong>Budget Planner</strong>
                    <div class="muted" style="font-size: 12px;">Dashboard</div>
                </div>
            </div>
            <nav class="nav">
                <a class="active" href="#">Overview</a>
                <a href="#">Projects</a>
                <a href="#">Budget Plan</a>
                <a href="#">Requests / Committed / Payments</a>
                <a href="#">Timeline</a>
                <a href="#">Reports</a>
                <a href="#">Admin</a>
            </nav>
            <div class="meta">
                <div>อัปเดตล่าสุด: 14:30 น.</div>
                <div>สถานะข้อมูล: พร้อมเชื่อมต่อ MySQL</div>
                <div class="chip">DB: <?= $mysqlConfig['database'] ?></div>
            </div>
        </aside>

        <main class="main">
            <header class="topbar">
                <div class="search">
                    <span>🔎</span>
                    <input type="text" placeholder="ค้นหา Project / WBS / Vendor / Ref" />
                </div>
                <div class="filters">
                    <select>
                        <option>สถานะโครงการ: ทั้งหมด</option>
                        <option>กำลังดำเนินการ</option>
                        <option>รออนุมัติ</option>
                        <option>ปิดโครงการ</option>
                    </select>
                    <select>
                        <option>ปีงบ 2567</option>
                        <option>ปีงบ 2566</option>
                    </select>
                    <select>
                        <option>หมวดค่าใช้จ่าย: ทั้งหมด</option>
                        <option>วัสดุ/อุปกรณ์</option>
                        <option>ดำเนินการ</option>
                        <option>บริหารโครงการ</option>
                    </select>
                    <button class="button">+ New Cost Request</button>
                    <button class="button primary">+ New Milestone</button>
                </div>
            </header>

            <section class="header">
                <div>
                    <h1>ระบบจัดการแผนงบประมาณ</h1>
                    <div class="muted">แยกงบตั้งต้น / ผูกพัน / จ่ายจริง พร้อมผูกกับ Project → WBS → หมวด → ช่วงเวลา</div>
                </div>
                <div class="actions">
                    <button class="button">ดาวน์โหลดรายงาน</button>
                    <button class="button">เชื่อมต่อ MySQL</button>
                </div>
            </section>

            <section class="grid cards">
                <?php foreach ($summaryCards as $card): ?>
                    <div class="card">
                        <h3><?= $card['title'] ?></h3>
                        <div class="value"><?= $card['value'] ?></div>
                        <div class="status">
                            <span><?= $card['status'] ?></span>
                            <span class="badge <?= $card['badge'] ?>"><?= $card['badgeText'] ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </section>

            <section class="grid split">
                <div class="card">
                    <div class="section-title">
                        <h2>Budget by Category</h2>
                        <span class="badge">Planned vs Committed vs Actual</span>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>หมวด</th>
                                <th>Planned</th>
                                <th>Committed</th>
                                <th>Actual</th>
                                <th>Remaining</th>
                                <th>%Used</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($budgetCategories as $item): ?>
                                <?php
                                    $remaining = $item['planned'] - max($item['committed'], $item['actual']);
                                    $usedPercent = percentUsed($item['planned'], $item['actual']);
                                ?>
                                <tr>
                                    <td><?= $item['category'] ?></td>
                                    <td><?= formatBaht($item['planned']) ?></td>
                                    <td><?= formatBaht($item['committed']) ?></td>
                                    <td><?= formatBaht($item['actual']) ?></td>
                                    <td>
                                        <span class="badge <?= $remaining < 150000 ? 'warning' : 'success' ?>">
                                            <?= formatBaht($remaining) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="progress thin">
                                            <span style="width: <?= $usedPercent ?>%;"></span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card">
                    <div class="section-title">
                        <h2>Milestones (Upcoming)</h2>
                        <span class="badge">4 รายการ</span>
                    </div>
                    <div class="stack">
                        <?php foreach ($milestones as $item): ?>
                            <div class="milestone">
                                <div>
                                    <strong><?= $item['title'] ?></strong>
                                    <div class="muted"><?= $item['date'] ?> · <?= $item['owner'] ?></div>
                                </div>
                                <span class="badge info"><?= $item['status'] ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="grid split">
                <div class="card">
                    <div class="section-title">
                        <h2>ภาพรวมโครงการหลัก</h2>
                        <span class="badge">3 โครงการ</span>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>โครงการ</th>
                                <th>เจ้าของ</th>
                                <th>ความคืบหน้า</th>
                                <th>ความเสี่ยง</th>
                                <th>สถานะ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projects as $project): ?>
                                <tr>
                                    <td><?= $project['name'] ?></td>
                                    <td><?= $project['owner'] ?></td>
                                    <td>
                                        <div class="progress" style="width: 140px;">
                                            <span style="width: <?= $project['progress'] ?>%;"></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge <?= $project['risk'] === 'กลาง' ? 'warning' : 'success' ?>">
                                            <?= $project['risk'] ?>
                                        </span>
                                    </td>
                                    <td><?= $project['status'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card">
                    <div class="section-title">
                        <h2>Spending Trend (รายเดือน)</h2>
                        <span class="badge">Planned vs Actual</span>
                    </div>
                    <div class="trend">
                        <?php foreach ($spendingTrend as $item): ?>
                            <?php
                                $plannedHeight = (int) round(($item['planned'] / 300000) * 100);
                                $actualHeight = (int) round(($item['actual'] / 300000) * 100);
                            ?>
                            <div class="trend-item">
                                <div class="bars">
                                    <span class="planned" style="height: <?= $plannedHeight ?>%;"></span>
                                    <span class="actual" style="height: <?= $actualHeight ?>%;"></span>
                                </div>
                                <div class="muted"><?= $item['month'] ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="grid split">
                <div class="card">
                    <div class="section-title">
                        <h2>Activity Feed</h2>
                        <span class="badge">ล่าสุด</span>
                    </div>
                    <div class="feed">
                        <?php foreach ($activityFeed as $item): ?>
                            <div class="feed-item">
                                <div>
                                    <strong><?= $item['actor'] ?></strong>
                                    <span><?= $item['action'] ?></span>
                                    <div class="muted"><?= $item['meta'] ?></div>
                                </div>
                                <div class="feed-meta">
                                    <span class="badge <?= $item['badge'] ?>"><?= $item['badge'] ?></span>
                                    <span class="muted"><?= $item['time'] ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="card">
                    <div class="section-title">
                        <h2>Attention / Alerts</h2>
                        <span class="badge">ต้องจัดการ</span>
                    </div>
                    <div class="stack">
                        <?php foreach ($alerts as $alert): ?>
                            <div class="alert <?= $alert['level'] ?>">
                                <strong><?= $alert['title'] ?></strong>
                                <p class="muted" style="margin: 6px 0 0;">
                                    <?= $alert['detail'] ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="chart">
                        <div class="chart-header">
                            <div>
                                <strong>แนวโน้มการใช้จ่าย</strong>
                                <div class="muted">อัปเดตรายเดือน</div>
                            </div>
                            <span class="badge">จำลอง</span>
                        </div>
                        <div class="chart-bars">
                            <span style="height: 40%;"></span>
                            <span style="height: 55%;"></span>
                            <span style="height: 72%;"></span>
                            <span style="height: 63%;"></span>
                            <span style="height: 80%;"></span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid">
                <div class="section-title">
                    <h2>Timeline แผนการใช้งบประมาณ</h2>
                    <span class="badge">ไตรมาส 1</span>
                </div>
                <div class="timeline">
                    <?php foreach ($timeline as $item): ?>
                        <div class="timeline-item">
                            <div class="date"><?= $item['date'] ?></div>
                            <div class="details">
                                <h4><?= $item['title'] ?></h4>
                                <p class="muted" style="margin: 0 0 8px;">
                                    <?= $item['detail'] ?>
                                </p>
                                <div class="flex">
                                    <?php foreach ($item['chips'] as $chip): ?>
                                        <span class="chip"><?= $chip ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
