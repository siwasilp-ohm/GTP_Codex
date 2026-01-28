<?php
$mysqlConfig = [
    'host' => 'localhost',
    'database' => 'budget_planner',
    'user' => 'budget_admin',
    'password' => '********',
];

$summaryCards = [
    [
        'title' => 'ค่าวัสดุอุปกรณ์',
        'value' => '฿ 1,200,000',
        'status' => 'ใช้ไปแล้ว 58%',
        'badge' => 'success',
        'badgeText' => 'อยู่ในกรอบ',
    ],
    [
        'title' => 'ค่าดำเนินการ',
        'value' => '฿ 780,000',
        'status' => 'คงเหลือ 32%',
        'badge' => 'warning',
        'badgeText' => 'เร่งรัด',
    ],
    [
        'title' => 'ค่าบริหารโครงการ',
        'value' => '฿ 420,000',
        'status' => 'คงเหลือ 48%',
        'badge' => 'success',
        'badgeText' => 'พร้อมใช้',
    ],
    [
        'title' => 'งบประมาณรวม',
        'value' => '฿ 2,400,000',
        'status' => 'ใช้ไป 61%',
        'badge' => 'danger',
        'badgeText' => 'เฝ้าระวัง',
    ],
];

$budgetBreakdown = [
    [
        'category' => 'วัสดุอุปกรณ์หลัก',
        'planned' => 1200000,
        'used' => 696000,
        'owner' => 'ฝ่ายจัดซื้อ',
        'status' => 'ควบคุมได้',
    ],
    [
        'category' => 'ค่าดำเนินการรายไตรมาส',
        'planned' => 780000,
        'used' => 530000,
        'owner' => 'ฝ่ายปฏิบัติการ',
        'status' => 'เร่งรัด',
    ],
    [
        'category' => 'ค่าบริหารจัดการโครงการ',
        'planned' => 420000,
        'used' => 218000,
        'owner' => 'PMO',
        'status' => 'ปกติ',
    ],
];

$projects = [
    [
        'name' => 'ระบบ ERP หน่วยงานกลาง',
        'owner' => 'กองแผนงาน',
        'progress' => 72,
        'status' => 'กำลังดำเนินการ',
        'risk' => 'ต่ำ',
    ],
    [
        'name' => 'ปรับปรุงโครงสร้างเครือข่าย',
        'owner' => 'ฝ่ายเทคโนโลยี',
        'progress' => 48,
        'status' => 'รออนุมัติ',
        'risk' => 'กลาง',
    ],
    [
        'name' => 'จัดซื้อวัสดุครุภัณฑ์',
        'owner' => 'คลังพัสดุ',
        'progress' => 86,
        'status' => 'ใกล้เสร็จสิ้น',
        'risk' => 'ต่ำ',
    ],
];

$recentExpenses = [
    [
        'title' => 'สัญญาจัดซื้ออุปกรณ์เซิร์ฟเวอร์',
        'date' => '15 ม.ค. 2567',
        'amount' => '฿ 240,000',
        'tag' => 'วัสดุอุปกรณ์',
    ],
    [
        'title' => 'จ้างที่ปรึกษาด้านระบบเครือข่าย',
        'date' => '18 ม.ค. 2567',
        'amount' => '฿ 96,000',
        'tag' => 'ค่าดำเนินการ',
    ],
    [
        'title' => 'ประชุมติดตามโครงการไตรมาส 1',
        'date' => '20 ม.ค. 2567',
        'amount' => '฿ 18,500',
        'tag' => 'บริหารโครงการ',
    ],
];

$alerts = [
    [
        'title' => 'ค่าใช้จ่ายดำเนินการเกินแผน 8%',
        'detail' => 'ตรวจสอบแผนงานปฏิบัติการที่ใช้ Outsource เพิ่ม',
        'level' => 'warning',
    ],
    [
        'title' => 'กำหนดส่งรายงานให้ผู้บริหารภายใน 3 วัน',
        'detail' => 'เตรียมสรุปผลการใช้จ่ายและความเสี่ยง',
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

function formatBaht(int $value): string
{
    return '฿ ' . number_format($value);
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
                    <div style="font-size: 12px; color: var(--muted);">Dashboard</div>
                </div>
            </div>
            <nav class="nav">
                <a class="active" href="#">ภาพรวม</a>
                <a href="#">แผนงบประมาณ</a>
                <a href="#">จัดซื้อจัดจ้าง</a>
                <a href="#">รายงานผล</a>
                <a href="#">ตั้งค่าโครงการ</a>
            </nav>
            <div class="meta">
                <div>อัปเดตล่าสุด: 14:30 น.</div>
                <div>สถานะข้อมูล: พร้อมเชื่อมต่อ MySQL</div>
                <div class="chip">DB: <?= $mysqlConfig['database'] ?></div>
            </div>
        </aside>

        <main class="main">
            <header class="header">
                <div>
                    <h1>ระบบจัดการแผนงบประมาณ</h1>
                    <div style="color: var(--muted);">ติดตามค่าวัสดุอุปกรณ์ ค่าดำเนินการ และค่าบริหารโครงการแบบครบวงจร</div>
                </div>
                <div class="actions">
                    <button class="button">ดาวน์โหลดรายงาน</button>
                    <button class="button">เชื่อมต่อ MySQL</button>
                    <button class="button primary">สร้างแผนงบใหม่</button>
                </div>
            </header>

            <section class="toolbar">
                <div class="toolbar-item">
                    <span class="label">ช่วงเวลา</span>
                    <strong>ม.ค. - มี.ค. 2567</strong>
                </div>
                <div class="toolbar-item">
                    <span class="label">โครงการหลัก</span>
                    <strong>ทั้งหมด 3 โครงการ</strong>
                </div>
                <div class="toolbar-item">
                    <span class="label">สถานะงบ</span>
                    <div class="pill-group">
                        <span class="pill success">ตามแผน</span>
                        <span class="pill warning">ต้องเร่งรัด</span>
                        <span class="pill danger">เฝ้าระวัง</span>
                    </div>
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
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card">
                    <div class="section-title">
                        <h2>สัดส่วนงบประมาณ</h2>
                        <span class="badge">ปีงบ 2567</span>
                    </div>
                    <div class="stack">
                        <div>
                            <div class="row-between">
                                <span>ค่าวัสดุอุปกรณ์</span>
                                <strong>50%</strong>
                            </div>
                            <div class="progress"><span style="width: 50%;"></span></div>
                        </div>
                        <div>
                            <div class="row-between">
                                <span>ค่าดำเนินการ</span>
                                <strong>32%</strong>
                            </div>
                            <div class="progress"><span style="width: 32%; background: var(--warning);"></span></div>
                        </div>
                        <div>
                            <div class="row-between">
                                <span>ค่าบริหารโครงการ</span>
                                <strong>18%</strong>
                            </div>
                            <div class="progress"><span style="width: 18%; background: var(--success);"></span></div>
                        </div>
                    </div>
                    <div class="flex" style="margin-top: 16px;">
                        <span class="chip">ปรับปรุงข้อมูลล่าสุด</span>
                        <span class="chip">ตรวจสอบโดยฝ่ายการเงิน</span>
                    </div>
                </div>
            </section>

            <section class="grid split">
                <div class="card">
                    <div class="section-title">
                        <h2>สถานะงบประมาณรายหมวด</h2>
                        <span class="badge">เทียบแผนกับใช้จริง</span>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>หมวดงบ</th>
                                <th>งบตั้งต้น</th>
                                <th>ใช้จริง</th>
                                <th>คงเหลือ</th>
                                <th>เจ้าของ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($budgetBreakdown as $item): ?>
                                <?php $remaining = $item['planned'] - $item['used']; ?>
                                <tr>
                                    <td><?= $item['category'] ?></td>
                                    <td><?= formatBaht($item['planned']) ?></td>
                                    <td><?= formatBaht($item['used']) ?></td>
                                    <td>
                                        <span class="badge <?= $remaining < 200000 ? 'warning' : 'success' ?>">
                                            <?= formatBaht($remaining) ?>
                                        </span>
                                    </td>
                                    <td><?= $item['owner'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card">
                    <div class="section-title">
                        <h2>รายการใช้จ่ายล่าสุด</h2>
                        <span class="badge">3 รายการ</span>
                    </div>
                    <div class="list">
                        <?php foreach ($recentExpenses as $expense): ?>
                            <div class="list-item">
                                <div>
                                    <strong><?= $expense['title'] ?></strong>
                                    <div class="muted"><?= $expense['date'] ?></div>
                                </div>
                                <div class="right">
                                    <div><?= $expense['amount'] ?></div>
                                    <span class="chip"><?= $expense['tag'] ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="grid split">
                <div class="card">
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
                </div>

                <div class="card">
                    <div class="section-title">
                        <h2>สัญญาณแจ้งเตือน</h2>
                        <span class="badge">2 รายการ</span>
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
        </main>
    </div>
</body>
</html>
