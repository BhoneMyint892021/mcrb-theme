<?php
/**
 * Tools > "MCRB tools" > "Apply Thai glossary": saves the theme's
 * Thai wording into TranslatePress (English → Thai) as human reviewed,
 * overwriting Google's machine translations.
 *
 * Two TranslatePress tables are written:
 * - the gettext table (theme strings, matched by the exact English template
 *   the theme uses, e.g. "%s Google reviews", domain "mcrb"; the number is
 *   put in after translation);
 * - always the dictionary table too (page text, matched by the English as
 *   shown, e.g. "741 Google reviews", as written and HTML-escaped: "&amp;").
 *   A page-text row that does not exist yet is inserted ("inserted"), so an
 *   old Google translation is never left in place.
 * TranslatePress records strings when a Thai page is opened: open the Thai
 * pages once, then click the button again for the rows "not found".
 *
 * Admins only, nonce-protected, loaded in the admin only. Safe to run again.
 *
 * @package MCRB
 */

defined( 'ABSPATH' ) || exit;

/**
 * The glossary: [English template, Thai template, values for the
 * placeholders (to find the page text), note].
 *
 * @return array<int,array{0:string,1:string,2:array,3:string}>
 */
function mcrb_thai_glossary() {
	$day   = mcrb_price( mcrb_bikes_from_price( 'day', 'scooter' ) ?: 300 );
	$month = mcrb_price( mcrb_bikes_from_price( 'month' ) ?: 3000 );
	// A numbers strip label as saved in the Customizer ('' = skipped).
	$stat = static function ( $i ) {
		$defaults = mcrb_stat_defaults();
		return trim( (string) get_theme_mod( "mcrb_stat_{$i}_label", $defaults[ $i ]['label'] ) );
	};
	$rows = array(
		array( 'Book', 'จอง', array(), '' ),
		array( 'Details', 'รายละเอียด', array(), '' ),
		array( 'Save %s%', 'ประหยัด %s%', array(), '' ),
		array( '/ day', '/ วัน', array(), '' ),
		array( '/ week', '/ สัปดาห์', array(), '' ),
		array( '/ month', '/ เดือน', array(), '' ),
		array( 'Per day', 'รายวัน', array(), '' ),
		array( 'Per week', 'รายสัปดาห์', array(), '' ),
		array( 'Per month', 'รายเดือน', array(), '' ),
		array( 'Pick-up', 'วันรับรถ', array(), '' ),
		array( 'Return', 'วันคืนรถ', array(), '' ),
		array( 'Pick-up date', 'วันที่รับรถ', array(), '' ),
		array( 'Return date', 'วันที่คืนรถ', array(), '' ),
		array( 'What will you ride?', 'คุณอยากขี่รถแบบไหน?', array(), '' ),
		array( 'Check availability', 'เช็กรถว่าง', array(), '' ),
		array( 'Renting in Bangkok since %s', 'ให้เช่ารถในกรุงเทพฯ ตั้งแต่ปี %s', array( mcrb_contact( 'mcrb_since' ) ), '' ),
		array( '%s Google reviews', 'รีวิวบน Google %s รายการ', array( mcrb_contact( 'mcrb_reviews_count' ) ), '' ),
		array( 'Read all reviews on Google', 'อ่านรีวิวทั้งหมดบน Google', array(), '' ),
		// 0.9.46: the riding school's Google profile box (lesson page only).
		// The profile name stays English (data-no-translation).
		array( '%s Google reviews', 'รีวิวบน Google %s รายการ', array( mcrb_contact( 'mcrb_lp_count' ) ), __( 'Lessons profile box (driving lesson page).', 'mcrb' ) ),
		array( 'Leave a review', 'เขียนรีวิว', array(), __( 'Lessons profile box button (driving lesson page).', 'mcrb' ) ),
		array( 'Chat on WhatsApp', 'แชทผ่าน WhatsApp', array(), '' ),
		array( 'Book on WhatsApp', 'จองผ่าน WhatsApp', array(), '' ),
		array( 'Directions', 'เส้นทาง', array(), '' ),
		array( 'Deposit', 'เงินมัดจำ', array(), '' ),
		array( 'Open daily', 'เปิดทุกวัน', array(), '' ),
		array( 'Our team answers on WhatsApp %s · the night bot takes bookings after hours', 'ทีมงานตอบทาง WhatsApp เวลา %s · หลังเวลาทำการ บอทกลางคืนรับจองให้', array( mcrb_contact( 'mcrb_hours' ) ), '' ),
		array( 'Scooters from %1$s a day, manual bikes, big scooters and BMW GS touring bikes. Monthly rentals from %2$s.', 'สกู๊ตเตอร์เริ่มต้น %1$s ต่อวัน มีทั้งรถเกียร์ บิ๊กสกู๊ตเตอร์ และรถทัวริ่ง BMW GS เช่ารายเดือนเริ่มต้น %2$s', array( $day, $month ), __( 'Hero lead (desktop). Prices are placeholders, never translated.', 'mcrb' ) ),
		array( 'Scooters from %1$s a day · monthly from %2$s', 'สกู๊ตเตอร์เริ่มต้น %1$s ต่อวัน · รายเดือนเริ่มต้น %2$s', array( $day, $month ), __( 'Hero lead (phones), same wording, shorter.', 'mcrb' ) ),
		// Bike classes: a motorbike is มอเตอร์ไซค์, never จักรยาน (bicycle).
		array( 'Manual bikes', 'รถเกียร์', array(), __( 'Class name (was City bikes; class key and /city-bikes/ unchanged). Also the H1 of /city-bikes/.', 'mcrb' ) ),
		array( 'Touring bikes', 'บิ๊กไบค์ทัวริ่ง', array(), '' ),
		array( 'Big bikes & touring', 'บิ๊กไบค์ทัวริ่ง', array(), '' ),
		array( 'Big scooters', 'บิ๊กสกู๊ตเตอร์', array(), '' ),
		array( 'Automatic scooters', 'สกู๊ตเตอร์ออโตเมติก', array(), '' ),
		array( 'Manual bike', 'รถเกียร์', array(), __( 'Singular (cards, form).', 'mcrb' ) ),
		array( 'Touring bike', 'บิ๊กไบค์ทัวริ่ง', array(), __( 'Singular (cards, form). My wording, same words.', 'mcrb' ) ),
		array( 'Big scooter', 'บิ๊กสกู๊ตเตอร์', array(), __( 'Singular (cards, form). My wording, same words.', 'mcrb' ) ),
		array( 'Automatic scooter', 'สกู๊ตเตอร์ออโตเมติก', array(), __( 'Singular (cards, form). My wording, same words.', 'mcrb' ) ),
		array( 'Bike', 'รถ', array(), __( 'Form label.', 'mcrb' ) ),
		array( 'Renting a bike', 'เช่ามอเตอร์ไซค์', array(), '' ),
		array( 'Buying a second-hand bike', 'ซื้อมอเตอร์ไซค์มือสอง', array(), '' ),
		array( 'Talk to us before you ride', 'คุยกับเราก่อนออกเดินทาง', array(), '' ),
		array( 'Book a bike', 'จองรถ', array(), '' ),
		array( 'Temporarily closed on Sundays', 'ปิดวันอาทิตย์ชั่วคราว', array(), __( 'The notice typed in the Customizer (page text).', 'mcrb' ) ),
		array( 'Mon–Sat', 'จันทร์–เสาร์', array(), '' ),
		// Part 16e.
		array( 'Riding lesson / test prep', 'คลาสเรียนขับ / เตรียมสอบใบขับขี่', array(), __( 'Again: Google made it "horse riding".', 'mcrb' ) ),
		array( 'Book a bike, ask about riding lessons and test prep, or come see the fleet on Sukhumvit 26. WhatsApp is the fastest way to reach us.', 'จองรถ สอบถามเรื่องคลาสเรียนขับหรือการเตรียมสอบ หรือแวะมาดูรถที่ร้านเราที่สุขุมวิท 26 ติดต่อทาง WhatsApp จะเร็วที่สุด', array(), __( 'Contact page hero lead.', 'mcrb' ) ),
		array( 'Deposit: %s', 'เงินมัดจำ: %s', array(), __( 'Contact page Ways to pay and Visit our shop.', 'mcrb' ) ),
		array( mcrb_contact( 'mcrb_deposit_pay' ), 'เงินสด โอนเงิน Wise หรือ Revolut', array(), __( 'Deposit payment (Customizer). If you change it there, change it here too.', 'mcrb' ) ),
		array( mcrb_payment( 'short' ), mcrb_payment( 'thai-list' ), array(), __( 'Ways to pay, short (booking box, footer), from the Customizer.', 'mcrb' ) ),
		array( 'Final drive', 'ระบบส่งกำลัง', array(), __( 'Bike specs (page text).', 'mcrb' ) ),
		array( 'Belt', 'สายพาน', array(), __( 'Bike specs (page text).', 'mcrb' ) ),
		array( 'Chain', 'โซ่', array(), __( 'Bike specs (page text).', 'mcrb' ) ),
		array( 'big bikes', 'บิ๊กไบค์', array(), '' ),
		array( 'Big bikes', 'บิ๊กไบค์', array(), '' ),
		array( 'Pick-up & contact', 'รับรถและติดต่อ', array(), '' ),
		array( 'Other', 'อื่นๆ', array(), '' ),
		array( 'Still not sure?', 'ยังไม่แน่ใจใช่ไหม?', array(), '' ),
		array( 'All posts', 'บทความทั้งหมด', array(), '' ),
		array( 'Renting a bike', 'เช่ารถ', array(), __( 'Blog topic (0.9.16, developer): card badge and chip.', 'mcrb' ) ),
		array( 'Riding & safety', 'ขับขี่และความปลอดภัย', array(), __( 'Blog topic (0.9.16).', 'mcrb' ) ),
		array( 'Bangkok by bike', 'เที่ยวกรุงเทพฯ ด้วยมอเตอร์ไซค์', array(), __( 'Blog topic (0.9.16).', 'mcrb' ) ),
		array( 'Blog topics', 'หัวข้อบล็อก', array(), __( 'Blog chips (screen readers).', 'mcrb' ) ),
		array( 'All posts →', 'บทความทั้งหมด →', array(), '' ),
		array( 'Read the guide →', 'อ่านบทความ →', array(), __( 'The theme says "Read the guide →" (with the arrow).', 'mcrb' ) ),
		array( '%d min read', 'อ่าน %d นาที', array(), '' ),
		array( '✓ Kids’ helmets and raincoats on request', '✓ มีเสื้อกันฝนและหมวกกันน็อกเด็กให้ตามคำขอ', array(), __( 'Booking box.', 'mcrb' ) ),
		array( 'free · kids’ helmets and raincoats on request', 'ฟรี · มีเสื้อกันฝนและหมวกกันน็อกเด็กให้ตามคำขอ', array(), __( 'Bike page "2 helmets" card. Same Thai, with "free".', 'mcrb' ) ),
		array( '+ phone holder · kids’ helmets and raincoats on request', '+ ที่วางโทรศัพท์ · มีเสื้อกันฝนและหมวกกันน็อกเด็กให้ตามคำขอ', array(), __( 'FAQ page "Included" card. Same Thai, with the phone holder.', 'mcrb' ) ),
		array( '+ passport copy, deposit back at drop-off', '+ สำเนาพาสปอร์ต คืนเงินมัดจำเมื่อคืนรถ', array(), __( 'Bike page deposit card. The theme says "deposit back at drop-off".', 'mcrb' ) ),
		// Part 16f: deposit = มัดจำ (not ฝากเงิน), passport = พาสปอร์ต, insurance = พ.ร.บ.
		array( '✓ Deposit %s + passport copy', '✓ มัดจำ %s + สำเนาพาสปอร์ต', array(), __( 'Booking box.', 'mcrb' ) ),
		array( '✓ Deposit + passport copy', '✓ มัดจำ + สำเนาพาสปอร์ต', array(), __( 'Booking box, bike without a deposit.', 'mcrb' ) ),
		array( mcrb_contact( 'mcrb_deposit_note' ), 'มัดจำตั้งแต่ ฿2,000 + สำเนาพาสปอร์ต', array(), __( 'Deposit note (Customizer), contact page "Ways to pay". If you change it there, change it here too.', 'mcrb' ) ),
		array( mcrb_payment(), mcrb_payment( 'thai-full' ), array(), __( 'Ways to pay (Customizer), contact page. My wording.', 'mcrb' ) ),
		array( 'Deposit from %s + passport copy', 'มัดจำตั้งแต่ %s + สำเนาพาสปอร์ต', array(), __( 'Category page chip.', 'mcrb' ) ),
		array( 'Deposit from', 'มัดจำตั้งแต่', array(), __( 'FAQ page card.', 'mcrb' ) ),
		array( 'standard compulsory (%s)', 'ประกันภาคบังคับ (%s)', array(), __( 'Bike page "Insurance" card; %s = พ.ร.บ. on Thai pages.', 'mcrb' ) ),
		array( 'Yes: the standard compulsory insurance (%s).', 'มี: ประกันภาคบังคับ (%s)', array(), __( 'Bike page "Is insurance included?". My wording.', 'mcrb' ) ),
		array( 'Two free helmets, a free phone holder and the standard compulsory insurance (%s). Kids’ helmets and raincoats on request. Fill up with Gasohol 95.', 'หมวกกันน็อกฟรี 2 ใบ ที่วางโทรศัพท์ฟรี และประกันภาคบังคับ (%s) มีเสื้อกันฝนและหมวกกันน็อกเด็กให้ตามคำขอ เติมน้ำมัน Gasohol 95', array(), __( 'Homepage FAQ answer. My wording.', 'mcrb' ) ),
		array( 'Standard compulsory insurance (Por Ror Bor)', 'ประกันภาคบังคับ (พ.ร.บ.)', array(), '' ),
		array( 'Every bike has the standard compulsory motor insurance required by Thai law (Por Ror Bor).', 'รถทุกคันมีประกันภาคบังคับตามกฎหมายไทย (พ.ร.บ.)', array(), __( 'FAQ page answer (page text). My wording.', 'mcrb' ) ),
		array( 'Fastest · night bot after hours', 'เร็วที่สุด · บอทรับจองนอกเวลาทำการ', array(), __( 'Contact page WhatsApp tile.', 'mcrb' ) ),
		array( 'Ask us on WhatsApp', 'สอบถามเราทาง WhatsApp', array(), '' ),
		array( 'Bring your passport — we only take a copy.', 'นำพาสปอร์ตมาด้วย — เราเก็บแค่สำเนา', array(), __( 'Contact page "Three things to know". My wording.', 'mcrb' ) ),
		array( 'Passport copy', 'สำเนาพาสปอร์ต', array(), __( 'FAQ page card.', 'mcrb' ) ),
		array( '+ the deposit', '+ มัดจำ', array(), __( 'FAQ page card.', 'mcrb' ) ),
		array( 'A copy of your passport and the %s deposit.', 'สำเนาพาสปอร์ตและมัดจำ %s', array(), __( 'Bike page "What do I need?". My wording.', 'mcrb' ) ),
		array( 'A copy of your passport and the deposit.', 'สำเนาพาสปอร์ตและมัดจำ', array(), __( 'Bike page "What do I need?". My wording.', 'mcrb' ) ),
		array( 'Bring your passport (we only take a copy) and the deposit (from ฿2,000). Two helmets and a phone holder are free; kids’ helmets and raincoats on request.', 'นำพาสปอร์ตมาด้วย (เราเก็บแค่สำเนา) และมัดจำ (ตั้งแต่ ฿2,000) หมวกกันน็อก 2 ใบและที่วางโทรศัพท์ฟรี มีเสื้อกันฝนและหมวกกันน็อกเด็กให้ตามคำขอ', array(), __( 'How it works, step 3. My wording.', 'mcrb' ) ),
		// Part 16g: Why choose us, second-hand, riding lessons, Work with us.
		array( 'Why choose us?', 'ทำไมต้องเลือกเรา?', array(), __( 'Why choose us: page H1. My wording.', 'mcrb' ) ),
		array( 'Why choose us', 'ทำไมต้องเลือกเรา', array(), __( 'Footer link. My wording.', 'mcrb' ) ),
		array( 'We have been renting motorbikes in Bangkok since 2013. Here is what you can expect when you rent with us.', 'เราให้เช่ามอเตอร์ไซค์ในกรุงเทพฯ มาตั้งแต่ปี 2013 นี่คือสิ่งที่คุณจะได้รับเมื่อเช่ากับเรา', array(), __( 'Why choose us: lead.', 'mcrb' ) ),
		array( 'A warm welcome', 'ต้อนรับอย่างอบอุ่น', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'A fresh towel and cold water when you arrive', 'ผ้าเย็นและน้ำเย็นเมื่อมาถึงร้าน', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'Fruit candies and a lucky game while you wait', 'ลูกอมรสผลไม้และเกมเสี่ยงโชคระหว่างรอ', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'A comfortable waiting area at our shop on Sukhumvit 26', 'มุมนั่งรอสบาย ๆ ที่ร้านของเราบนสุขุมวิท 26', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'Easy from start to finish', 'ง่ายตั้งแต่ต้นจนจบ', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'Book in minutes on WhatsApp', 'จองได้ในไม่กี่นาทีทาง WhatsApp', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'We only take a copy of your passport', 'เราเก็บแค่สำเนาพาสปอร์ตของคุณ', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'Pay by ' . mcrb_payment( 'short-or' ), 'จ่ายด้วย' . mcrb_payment( 'thai-short' ), array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'Two free helmets and a phone holder with every bike; kids’ helmets and raincoats on request', 'หมวกกันน็อก 2 ใบและที่วางโทรศัพท์ฟรีกับรถทุกคัน มีหมวกกันน็อกเด็กและเสื้อกันฝนให้ตามคำขอ', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'Free delivery within 2 km for repeat customers', 'ส่งรถฟรีในระยะ 2 กม. สำหรับลูกค้าประจำ', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'Help when you need it', 'ช่วยเหลือเมื่อคุณต้องการ', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'Our team answers Mon–Sat from 10:00 to 18:00', 'ทีมงานตอบวันจันทร์–เสาร์ เวลา 10:00–18:00', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'In the evening and on Sundays, our Night Bot takes your booking', 'ช่วงค่ำและวันอาทิตย์ บอทกลางคืนของเรารับจองให้', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'If something goes wrong with the bike during your rental, we can come to help you on site', 'หากรถมีปัญหาระหว่างการเช่า เราสามารถไปช่วยคุณถึงที่ได้', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'Well-kept bikes', 'มอเตอร์ไซค์ที่ดูแลอย่างดี', array(), __( 'Why choose us: heading.', 'mcrb' ) ),
		array( sprintf( 'More than %s bikes, from ฿300 scooters to BMW GS touring bikes', mcrb_fleet_size( true ) ), sprintf( 'รถมากกว่า %s คัน ตั้งแต่สกู๊ตเตอร์ ฿300 ไปจนถึงบิ๊กไบค์ทัวริ่ง BMW GS', mcrb_fleet_size( true ) ), array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'Regular maintenance and a check before every rental', 'บำรุงรักษาสม่ำเสมอและตรวจเช็กก่อนเช่าทุกครั้ง', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'Standard compulsory insurance (Por Ror Bor) on every bike', 'ประกันภาคบังคับ (พ.ร.บ.) กับรถทุกคัน', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'Better prices for longer rentals', 'เช่านานยิ่งคุ้ม', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'The longer you ride, the less you pay per day. Weekly and monthly rentals come with special discounted rates. Ask us on WhatsApp for a quote.', 'ยิ่งเช่านาน ราคาต่อวันยิ่งถูก เช่ารายสัปดาห์และรายเดือนมีราคาพิเศษ สอบถามราคาได้ทาง WhatsApp', array(), __( 'Why choose us. My wording.', 'mcrb' ) ),
		array( 'Buy a well-kept bike from our rental fleet. Contact us to see what’s available.', 'ซื้อมอเตอร์ไซค์สภาพดีจากกองรถเช่าของเรา ติดต่อเราเพื่อสอบถามรุ่นที่มีตอนนี้', array(), __( 'Second-hand: hero lead.', 'mcrb' ) ),
		array( 'Bikes for sale change often. Ask us on WhatsApp or by email what’s available now.', 'รถที่ขายเปลี่ยนบ่อย สอบถามเราทาง WhatsApp หรืออีเมลว่าตอนนี้มีคันไหนบ้าง', array(), __( 'Second-hand. My wording.', 'mcrb' ) ),
		array( 'Ask on WhatsApp', 'สอบถามทาง WhatsApp', array(), __( 'Second-hand button. My wording.', 'mcrb' ) ),
		array( 'Ask by email', 'สอบถามทางอีเมล', array(), __( 'Second-hand button. My wording.', 'mcrb' ) ),
		array( 'Ask before you buy', 'สอบถามก่อนซื้อ', array(), __( 'Second-hand side card. My wording.', 'mcrb' ) ),
		array( 'Price, a test ride or renting the bike first: ask us on WhatsApp or call.', 'ราคา การทดลองขี่ หรือเช่าก่อนซื้อ สอบถามเราทาง WhatsApp หรือโทรมา', array(), __( 'Second-hand side card. My wording.', 'mcrb' ) ),
		array( 'Ask us what’s available', 'สอบถามว่ามีคันไหนบ้าง', array(), __( 'How buying works, 1. My wording.', 'mcrb' ) ),
		array( 'Message us on WhatsApp or by email: tell us the kind of bike and your budget.', 'ส่งข้อความหาเราทาง WhatsApp หรืออีเมล บอกประเภทรถและงบประมาณของคุณ', array(), __( 'How buying works, 1. My wording.', 'mcrb' ) ),
		array( 'See the bike at the shop', 'ดูรถที่ร้าน', array(), __( 'How buying works, 2. My wording.', 'mcrb' ) ),
		array( 'Come to Sukhumvit 26 and look at the bike, open Mon–Sat %s.', 'แวะมาดูรถที่สุขุมวิท 26 เปิดวันจันทร์–เสาร์ %s', array(), __( 'How buying works, 2. My wording.', 'mcrb' ) ),
		array( 'Test it', 'ทดลองขี่', array(), __( 'How buying works, 3. My wording.', 'mcrb' ) ),
		array( 'Take it for a test ride, or rent it for a few days to be sure it suits you.', 'ทดลองขี่ หรือเช่าไปใช้สักสองสามวันเพื่อให้แน่ใจว่าเหมาะกับคุณ', array(), __( 'How buying works, 3. My wording.', 'mcrb' ) ),
		array( 'Pay and take it home', 'จ่ายเงินแล้วขี่กลับบ้าน', array(), __( 'How buying works, 4. My wording.', 'mcrb' ) ),
		array( 'Agree on the price, pay, and ride it home.', 'ตกลงราคา จ่ายเงิน แล้วขี่กลับบ้านได้เลย', array(), __( 'How buying works, 4. My wording.', 'mcrb' ) ),
		array( 'Riding test prep', 'เตรียมสอบขับขี่', array(), __( 'Service title. My wording.', 'mcrb' ) ),
		array( 'We teach you to ride, automatic or manual, and help you prepare for the practical riding test. We don’t help with licence applications or documents.', 'เราสอนขี่ ทั้งเกียร์ออโต้และเกียร์ธรรมดา และช่วยคุณเตรียมสอบขับขี่ภาคปฏิบัติ เราไม่ได้ช่วยเรื่องการยื่นขอใบขับขี่หรือเอกสาร', array(), __( 'Service text and FAQ answer. My wording.', 'mcrb' ) ),
		array( 'Automatic and manual riding lessons. Bike and helmet provided.', 'คลาสสอนขี่ทั้งเกียร์ออโต้และเกียร์ธรรมดา มีรถและหมวกกันน็อกให้', array(), __( 'Driving classes service text. My wording.', 'mcrb' ) ),
		array( 'We’re open to freelance scooter driving instructors in Bangkok. Tell us about yourself and we’ll get back to you.', 'เราเปิดรับครูสอนขี่สกู๊ตเตอร์ฟรีแลนซ์ในกรุงเทพฯ บอกเราเกี่ยวกับตัวคุณ แล้วเราจะติดต่อกลับ', array(), __( 'Work with us: intro. My wording.', 'mcrb' ) ),
		// Part 16h: numbers strip, second-hand page, service cards.
		array( $stat( 1 ), 'คันในร้าน', array(), __( 'Numbers strip: label under the number of bikes.', 'mcrb' ) ),
		array( $stat( 2 ), 'ในกรุงเทพฯ', array(), __( 'Numbers strip: label under "Since 2013".', 'mcrb' ) ),
		array( $stat( 4 ), 'ต่อวัน เริ่มต้น', array(), __( 'Numbers strip: label under the price.', 'mcrb' ) ),
		array( $stat( 5 ), 'เปิดทุกวัน 10:00–18:00 น.', array(), __( 'Numbers strip: label under "7 days".', 'mcrb' ) ),
		array( 'Second-hand motorbikes', 'มอเตอร์ไซค์มือสอง', array(), __( 'Second-hand: H1, breadcrumb, service card.', 'mcrb' ) ),
		array( 'Bikes for sale', 'มอเตอร์ไซค์ที่พร้อมขาย', array(), __( 'Second-hand: section title.', 'mcrb' ) ),
		array( 'How buying works', 'ขั้นตอนการซื้อ', array(), __( 'Second-hand: steps title.', 'mcrb' ) ),
		array( 'Every bike we sell comes from our own rental fleet, so we know its history and how it has been looked after.', 'ทุกคันที่เราขายมาจากกองรถเช่าของเราเอง เราจึงรู้ประวัติและการดูแลรถทุกคัน', array(), __( 'Second-hand: text under the steps.', 'mcrb' ) ),
		array( 'Bikes for sale change often. Message us on WhatsApp or email us to ask what is available, the price, and when you can see it at our shop on Sukhumvit 26.', 'มอเตอร์ไซค์ที่ขายเปลี่ยนบ่อย ทักเราทาง WhatsApp หรืออีเมลเพื่อสอบถามรุ่นที่มี ราคา และนัดดูรถที่ร้านเราที่สุขุมวิท 26', array(), __( 'Second-hand: text under the steps.', 'mcrb' ) ),
		array( 'Day, week & month rental', 'เช่ารายวัน รายสัปดาห์ รายเดือน', array(), __( 'Service card title.', 'mcrb' ) ),
		array( 'Big touring bikes', 'บิ๊กไบค์ทัวริ่ง', array(), __( 'Service card title.', 'mcrb' ) ),
		array( 'Riding lessons & test prep', 'คลาสเรียนขับและเตรียมสอบ', array(), __( 'Service card title.', 'mcrb' ) ),
		array( 'Delivery', 'บริการส่งรถ', array(), __( 'Service card title.', 'mcrb' ) ),
		array( 'Learn more →', 'ดูเพิ่มเติม →', array(), __( 'Service card link.', 'mcrb' ) ),
		array( 'Learn more', 'ดูเพิ่มเติม', array(), __( 'Service card link (homepage, the arrow is separate).', 'mcrb' ) ),
		array( 'See more →', 'ดูเพิ่มเติม →', array(), __( 'Services page button.', 'mcrb' ) ),
		array( 'Scooters to big scooters. The longer you ride, the less you pay per day.', 'ตั้งแต่สกู๊ตเตอร์ถึงบิ๊กสกู๊ตเตอร์ ยิ่งเช่านาน ราคาต่อวันยิ่งถูก', array(), __( 'Service card text. My wording.', 'mcrb' ) ),
		array( 'Kawasaki Versys 650 and BMW GS 1200 / GSA 1200 for trips across Thailand.', 'Kawasaki Versys 650 และ BMW GS 1200 / GSA 1200 สำหรับทริปทั่วประเทศไทย', array(), __( 'Service card text. My wording.', 'mcrb' ) ),
		array( 'Automatic and manual lessons, bike and helmet provided. We also help you prepare for the practical riding test.', 'สอนขี่ทั้งเกียร์ออโต้และเกียร์ธรรมดา มีรถและหมวกกันน็อกให้ และเราช่วยคุณเตรียมสอบขับขี่ภาคปฏิบัติด้วย', array(), __( 'Service card text. My wording.', 'mcrb' ) ),
		array( 'Buy a well-kept bike from our rental fleet.', 'ซื้อมอเตอร์ไซค์สภาพดีจากกองรถเช่าของเรา', array(), __( 'Service card text. My wording.', 'mcrb' ) ),
		array( 'Free delivery within 2 km of the shop, for repeat customers.', 'ส่งรถฟรีในระยะ 2 กม. จากร้าน สำหรับลูกค้าประจำ', array(), __( 'Service card text. My wording.', 'mcrb' ) ),
		// Part 16i: How it works, footer.
		array( 'Pay by %s. Staying a month or more? Call or message us first and we’ll hold a bike for you.', 'ชำระเงินด้วย %s อยู่นานหนึ่งเดือนขึ้นไป? โทรหรือทักเรามาก่อน แล้วเราจะเก็บรถไว้ให้คุณ', array( mcrb_payment( 'thai' ) ), __( 'How it works: intro. The ways to pay are the Thai list on Thai pages (mcrb_payment_thai()). My wording after the list.', 'mcrb' ) ),
		array( 'Pick up at Sukhumvit 26', 'รับรถได้ที่สุขุมวิท 26', array(), __( 'How it works: step 3 title.', 'mcrb' ) ),
		array( 'Bring it back on the agreed date. Monthly riders can extend easily.', 'คืนรถตามวันที่ตกลงไว้ ต่อเวลาเช่าเป็นรายเดือนได้ง่ายๆ', array(), __( 'How it works: step 4 text.', 'mcrb' ) ),
		array( 'Visit', 'แวะมาที่ร้าน', array(), __( 'Footer heading.', 'mcrb' ) ),
		array( 'Company', 'เกี่ยวกับเรา', array(), __( 'Footer heading.', 'mcrb' ) ),
		array( 'About', 'เกี่ยวกับเรา', array(), __( 'Footer heading / menu item.', 'mcrb' ) ),
		array( 'Mon–Sat %s · Sunday closed', 'จันทร์–เสาร์ %s หยุดวันอาทิตย์', array( mcrb_contact( 'mcrb_hours' ) ), __( 'Footer hours line.', 'mcrb' ) ),
		array( 'Mon – Sat: 10:00-18:00 (Sunday closed)', 'จันทร์ – เสาร์: 10:00-18:00 (หยุดวันอาทิตย์)', array(), __( 'Homepage / Contact old hours line, corrected (0.9.15; on /th/ the theme prints it in Thai).', 'mcrb' ) ),
		array( 'Mon–Sat 10:00–18:00', 'จันทร์–เสาร์ 10:00–18:00', array(), __( 'KSR page hours (0.9.22; on /th/ the theme prints it in Thai).', 'mcrb' ) ),
		// Part 17: Visit our shop.
		array( 'Visit our shop', 'แวะมาที่ร้านของเรา', array(), __( 'Visit our shop: title.', 'mcrb' ) ),
		array( 'Get directions', 'ดูเส้นทาง', array(), __( 'Visit our shop: button.', 'mcrb' ) ),
		array( 'Look for the blue Rent a Scooter sign at the gate.', 'สังเกตป้าย Rent a Scooter สีฟ้าที่ประตู', array(), __( 'Visit our shop: Find us line (Customizer default).', 'mcrb' ) ),
		array( 'Sukhumvit 26', 'สุขุมวิท 26', array(), __( 'Visit our shop: eyebrow. My wording.', 'mcrb' ) ),
		// Part 17b: Visit our shop, What to bring.
		array( 'What to bring', 'สิ่งที่ต้องนำมา', array(), __( 'Visit our shop.', 'mcrb' ) ),
		array( 'Your passport (we keep a copy)', 'พาสปอร์ต (เราเก็บสำเนาไว้)', array(), __( 'Visit our shop. พาสปอร์ต, like everywhere else (Fix Thai words turns หนังสือเดินทาง into พาสปอร์ต).', 'mcrb' ) ),
		array( 'Cash, bank transfer, Wise or Revolut', 'เงินสด โอนผ่านธนาคาร Wise หรือ Revolut', array(), __( 'Customizer Deposit payment (after "Deposit:").', 'mcrb' ) ),
		// Part 17c: WhatsApp greeting (for reference: the message goes into the wa.me
		// link as a plain string, mcrb_whatsapp_greeting() picks the Thai line on Thai pages).
		array( 'Hi! I found you on motorcyclerentalbangkok.com.', 'สวัสดีครับ/ค่ะ เจอร้านจาก motorcyclerentalbangkok.com', array(), __( 'WhatsApp message greeting.', 'mcrb' ) ),
		// Part 17f: About us, "Who we are" card (brand names stay English).
		array( 'Who we are', 'เราคือใคร', array(), __( 'About us: Who we are card title.', 'mcrb' ) ),
		array( 'Motorcycle Rental Bangkok is the website of the Rent A Scooter Bangkok shop on Sukhumvit 26. Same shop, same team, same Google reviews — since 2013. When you message us on WhatsApp or visit the shop, you’ll see the Rent A Scooter Bangkok name.', 'Motorcycle Rental Bangkok คือเว็บไซต์ของร้าน Rent A Scooter Bangkok ที่สุขุมวิท 26 ร้านเดียวกัน ทีมเดียวกัน รีวิว Google เดียวกัน ตั้งแต่ปี 2013 เมื่อคุณทักมาทาง WhatsApp หรือมาที่ร้าน คุณจะเห็นชื่อ Rent A Scooter Bangkok', array(), __( 'About us: Who we are card text.', 'mcrb' ) ),
		array( 'Visit Rent A Scooter Bangkok →', 'ไปที่ Rent A Scooter Bangkok →', array(), __( 'About us: Who we are card link.', 'mcrb' ) ),
		// Part 17g: FAQ answer with the ways to pay, from the Customizer "Ways to pay".
		array( 'When you pick up the bike. We take ' . mcrb_payment( 'and' ) . '.', 'ชำระค่าเช่าตอนรับรถ เรารับ' . mcrb_payment( 'thai' ), array(), __( 'FAQ answer "When can I pay the rent?". My wording around the list.', 'mcrb' ) ),
		// Part 17h: Manual bikes (class "city") and the short line under each class.
		array( 'No gears · %s', 'ไม่มีเกียร์ · %s', array( mcrb_bike_class_range( 'scooter' ) ), __( 'Class line: automatic scooters (cc from the bikes).', 'mcrb' ) ),
		array( 'Gears + clutch · %s', 'มีเกียร์ + คลัตช์ · %s', array( mcrb_bike_class_range( 'city' ) ), __( 'Class line: manual bikes.', 'mcrb' ) ),
		array( 'Automatic · %s', 'เกียร์ออโต้ · %s', array( mcrb_bike_class_range( 'big-scooter' ) ), __( 'Class line: big scooters.', 'mcrb' ) ),
		array( 'Manual · %scc and up', 'เกียร์ธรรมดา · %scc ขึ้นไป', array( mcrb_bike_class_range( 'touring' ) ), __( 'Class line: touring bikes.', 'mcrb' ) ),
		array( 'Why a manual bike', 'ทำไมต้องรถเกียร์', array(), __( 'Manual bikes page: eyebrow of the text. My wording.', 'mcrb' ) ),
		array( 'Gears and a clutch, for riders who like to shift: the Honda MSX 125 and the Kawasaki Z250 SL. Not sure you can ride a manual? Book a %s first.', 'มีเกียร์และคลัตช์ สำหรับคนที่ชอบเปลี่ยนเกียร์เอง: Honda MSX 125 และ Kawasaki Z250 SL ไม่แน่ใจว่าขี่รถเกียร์ได้ไหม? จอง%sก่อน', array(), __( 'Manual bikes page: hero lead (%s = "riding lesson", a link). My wording.', 'mcrb' ) ),
		array( 'riding lesson', 'คลาสเรียนขับ', array(), __( 'Manual bikes page: the link in the hero lead.', 'mcrb' ) ),
		array( 'Great for the city and short trips out of Bangkok (Z250 SL).', 'เหมาะกับการขี่ในเมืองและทริปสั้น ๆ นอกกรุงเทพฯ (Z250 SL)', array(), __( 'Manual bikes page: line at the top of the text. My wording.', 'mcrb' ) ),
		array( 'Automatic scooters, manual bikes, big scooters and touring bikes. Rent by the day, week or month.', 'สกู๊ตเตอร์ออโตเมติก รถเกียร์ บิ๊กสกู๊ตเตอร์ และบิ๊กไบค์ทัวริ่ง เช่ารายวัน รายสัปดาห์ หรือรายเดือน', array(), __( 'Motorbikes page: hero lead. My wording.', 'mcrb' ) ),
		array( 'Scooters, manual bikes and big touring bikes by the day, week or month, from our shop on Sukhumvit 26.', 'สกู๊ตเตอร์ รถเกียร์ และบิ๊กไบค์ทัวริ่ง เช่ารายวัน รายสัปดาห์ หรือรายเดือน จากร้านของเราที่สุขุมวิท 26', array(), __( 'Footer: brand line. My wording.', 'mcrb' ) ),
		// Part 18.
		array( 'The night bot takes bookings after hours.', 'หลังเวลาทำการ บอทกลางคืนรับจองให้', array(), __( 'Night bot line (Text fixes, page texts).', 'mcrb' ) ),
		array( 'Motorbike rentals in Bangkok since 2013: scooters, manual bikes, big scooters and touring bikes from our shop on Sukhumvit 26.', 'เช่ามอเตอร์ไซค์ในกรุงเทพฯ ตั้งแต่ปี 2013: สกู๊ตเตอร์ รถเกียร์ บิ๊กสกู๊ตเตอร์ และบิ๊กไบค์ทัวริ่ง จากร้านของเราที่สุขุมวิท 26', array(), __( 'About us: hero lead. My wording.', 'mcrb' ) ),
		array( 'Our team', 'ทีมของเรา', array(), __( 'About us: the old team heading. My wording.', 'mcrb' ) ),
		array( 'Our team speaks English and Thai.', 'ทีมของเราพูดภาษาอังกฤษและภาษาไทย', array(), __( 'Text fixes: language line. My wording.', 'mcrb' ) ),
		array( 'Can I extend my rental?', 'ขอต่อเวลาเช่าได้ไหม?', array(), __( 'FAQ question (Update FAQ answers). My wording.', 'mcrb' ) ),
		array( 'Yes. Message us on WhatsApp before your return date and we’ll extend it. You can pay for the extra days by bank transfer, Wise or Revolut, or at the shop.', 'ได้ ทักเราทาง WhatsApp ก่อนวันคืนรถ แล้วเราจะต่อเวลาให้ จ่ายค่าวันที่เพิ่มได้ด้วยการโอนเงิน Wise หรือ Revolut หรือที่ร้าน', array(), __( 'FAQ answer (Update FAQ answers). My wording.', 'mcrb' ) ),
		// Part 18b: internship.
		array( 'Scooter Intern programme', 'โครงการฝึกงาน Scooter Intern', array(), __( 'Work with us: internship card.', 'mcrb' ) ),
		array( 'Apply for the internship', 'สมัครฝึกงาน', array(), __( 'Work with us: internship button.', 'mcrb' ) ),
		array( 'Want to learn the rental business in Bangkok? Join our internship programme.', 'อยากเรียนรู้ธุรกิจเช่ารถในกรุงเทพฯ? มาร่วมโครงการฝึกงานกับเรา', array(), __( 'Work with us: internship card.', 'mcrb' ) ),
		array( 'Students', 'นักศึกษา', array(), __( 'Work with us: internship card eyebrow. My wording.', 'mcrb' ) ),
		array( 'Students: we also take interns — %s', 'นักศึกษา: เรารับนักศึกษาฝึกงานด้วย — %s', array(), __( 'About us: line under Who we are (%s = "apply here", a link). My wording.', 'mcrb' ) ),
		array( 'apply here', 'สมัครที่นี่', array(), __( 'About us: internship link. My wording.', 'mcrb' ) ),
		// Part 18b: riding lesson prices (prices stay numbers).
		array( 'Riding lessons', 'คลาสเรียนขับ', array(), __( 'Lesson prices: eyebrow.', 'mcrb' ) ),
		array( 'Lesson prices', 'ราคาคลาสเรียนขับ', array(), __( 'Lesson prices: title. My wording.', 'mcrb' ) ),
		array( 'Private 1-on-1 riding lessons, bike and helmet included.', 'บทเรียนขับขี่ส่วนตัว 1 ต่อ 1 รวมรถและหมวกกันน็อก', array(), __( 'Lesson prices: lead.', 'mcrb' ) ),
		array( 'Automatic motorbike', 'เกียร์ออโต้', array(), __( 'Lesson prices: card title.', 'mcrb' ) ),
		array( 'Manual motorbike', 'เกียร์ธรรมดา', array(), __( 'Lesson prices: card title.', 'mcrb' ) ),
		array( '1 hour', '1 ชั่วโมง', array(), __( 'Lesson prices.', 'mcrb' ) ),
		array( '3-hour package', 'แพ็กเกจ 3 ชั่วโมง', array(), __( 'Lesson prices.', 'mcrb' ) ),
		array( 'Best value', 'คุ้มที่สุด', array(), __( 'Lesson prices: badge. My wording.', 'mcrb' ) ),
		array( 'From the 4th hour', 'ตั้งแต่ชั่วโมงที่ 4', array(), __( 'Lesson prices.', 'mcrb' ) ),
		array( '/ hour', '/ ชั่วโมง', array(), __( 'Lesson prices: after the 4th-hour price.', 'mcrb' ) ),
		array( '%s / hour', '%s / ชั่วโมง', array(), __( 'Lesson prices: price per hour.', 'mcrb' ) ),
		array( 'from %s / hour', 'เริ่มต้น %s / ชั่วโมง', array( function_exists( 'mcrb_lesson_price' ) ? mcrb_price( mcrb_lesson_price( 'auto', '1h' ) ) : '' ), __( 'Services page: riding lessons card; homepage strengths band. My wording.', 'mcrb' ) ),
		array( 'Book a lesson on WhatsApp', 'จองคลาสเรียนทาง WhatsApp', array(), __( 'Lesson prices: button. My wording.', 'mcrb' ) ),
		array( 'Private 1-on-1 lessons. Bike and helmet included. We help you prepare for the practical riding test; we don’t handle licence applications.', 'บทเรียนส่วนตัว 1 ต่อ 1 รวมรถและหมวกกันน็อก เราช่วยคุณเตรียมสอบขับขี่ภาคปฏิบัติ แต่ไม่ได้ช่วยเรื่องการยื่นขอใบขับขี่', array(), __( 'Lesson prices: note. My wording.', 'mcrb' ) ),
		array( 'How much is a riding lesson?', 'คลาสเรียนขับราคาเท่าไร?', array(), __( 'FAQ question (Update FAQ answers). My wording.', 'mcrb' ) ),
		array( mcrb_lesson_faq_answer(), mcrb_lesson_faq_answer_thai(), array(), __( 'FAQ answer, from the Customizer lesson prices. My wording.', 'mcrb' ) ),
		// Part 18c: driving class page hero lead.
		array( 'Private 1-on-1 riding lessons in Bangkok, on automatic or manual bikes. Learn the basics or get ready for your practical riding test.', 'บทเรียนขับขี่ส่วนตัว 1 ต่อ 1 ในกรุงเทพฯ ทั้งรถเกียร์ออโต้และเกียร์ธรรมดา เรียนพื้นฐานหรือเตรียมตัวสอบขับขี่ภาคปฏิบัติ', array(), __( 'Driving class page: hero lead.', 'mcrb' ) ),
		// Part 21: fleet wording (bikes in the shop + models counted).
		array( '%1$s bikes · %2$s models', 'รถกว่า %1$s คัน · %2$s รุ่น', array( mcrb_fleet_size( true ), mcrb_model_count() ), __( 'Motorbikes page badge, homepage fleet line (Thai: the number without "+").', 'mcrb' ) ),
		array( 'The fleet · %s', 'รถของเรา · %s', array(), __( 'Homepage: fleet eyebrow. My wording.', 'mcrb' ) ),
		array( '%s models', '%s รุ่น', array(), __( 'Category page badge.', 'mcrb' ) ),
		array( '%s model', '%s รุ่น', array(), __( 'Category page badge (one model).', 'mcrb' ) ),
		// Category titles and leads, with the same words (my wording, check).
		array( 'Automatic scooter rental in Bangkok', 'เช่าสกู๊ตเตอร์ออโตเมติกในกรุงเทพฯ', array(), __( 'Category title. My wording.', 'mcrb' ) ),
		array( 'Big scooter rental in Bangkok', 'เช่าบิ๊กสกู๊ตเตอร์ในกรุงเทพฯ', array(), __( 'Category title. My wording.', 'mcrb' ) ),
		array( 'Touring bike rental in Bangkok', 'เช่าบิ๊กไบค์ทัวริ่งในกรุงเทพฯ', array(), __( 'Category title. My wording.', 'mcrb' ) ),
		array( 'Big bike & touring bike rental in Bangkok', 'เช่าบิ๊กไบค์ทัวริ่งในกรุงเทพฯ', array(), __( 'Category title. My wording.', 'mcrb' ) ),
		array( 'No gears, easy to park and cheap on fuel. The easiest way to ride Bangkok.', 'ไม่มีเกียร์ จอดง่าย ประหยัดน้ำมัน วิธีขี่รอบกรุงเทพฯ ที่ง่ายที่สุด', array(), __( 'Category lead. My wording.', 'mcrb' ) ),
		array( 'More power and comfort for two, still automatic. Great for rides out of Bangkok.', 'บิ๊กสกู๊ตเตอร์แรงกว่าและนั่งสบายสำหรับสองคน ยังเป็นเกียร์ออโต้ เหมาะกับการขี่ออกนอกกรุงเทพฯ', array(), __( 'Category lead. My wording.', 'mcrb' ) ),
		array( 'Big bikes for long trips across Thailand. Comfortable for two, with room for luggage.', 'บิ๊กไบค์ทัวริ่งสำหรับทริปไกลทั่วประเทศไทย นั่งสบายสำหรับสองคน มีที่วางสัมภาระ', array(), __( 'Category lead. My wording.', 'mcrb' ) ),
		// Part 22: homepage of the approved design (board "Home (TH)"). The
		// Thai is the board's wording; "my wording" where the board has none.
		// Lines of the old homepage text shown in the new sections (hero
		// title, Why choose us cards…) keep their old Thai: not listed here.
		array( 'Home', 'หน้าแรก', array(), __( 'Menu.', 'mcrb' ) ),
		array( 'Our Motorcycles', 'รถของเรา', array(), __( 'Menu, fleet eyebrow, footer heading.', 'mcrb' ) ),
		array( 'Big Bike Rental', 'เช่าบิ๊กไบค์', array(), __( 'Menu, service card.', 'mcrb' ) ),
		array( 'Riding Lessons', 'คลาสเรียนขับ', array(), __( 'Menu.', 'mcrb' ) ),
		array( 'About us', 'เกี่ยวกับเรา', array(), __( 'Menu, footer.', 'mcrb' ) ),
		array( 'Secondhand motorcycles', 'รถมอเตอร์ไซค์มือสอง', array(), __( 'Menu, footer.', 'mcrb' ) ),
		array( 'FAQ', 'คำถามที่พบบ่อย', array(), __( 'Menu, homepage FAQ title, footer.', 'mcrb' ) ),
		array( 'Blog', 'บล็อก', array(), __( 'Menu, footer.', 'mcrb' ) ),
		array( 'Contact', 'ติดต่อ', array(), __( 'Menu, footer heading.', 'mcrb' ) ),
		array( 'Since %s · Sukhumvit 26', 'ตั้งแต่ปี %s · สุขุมวิท 26', array( mcrb_contact( 'mcrb_since' ) ), __( 'Top bar.', 'mcrb' ) ),
		array( 'big bikes, scooters & riding lessons', 'บิ๊กไบค์ สกู๊ตเตอร์ และคลาสเรียนขับ', array(), __( 'Hero: second line of the H1.', 'mcrb' ) ),
		array( '%s bikes from our shop on Sukhumvit 26. Two helmets and a phone holder come free with every bike.', 'รถมากกว่า %s คัน ที่ร้านของเราย่านสุขุมวิท 26 ทุกคันได้หมวกกันน็อก 2 ใบและที่วางโทรศัพท์ฟรี', array( mcrb_fleet_size() ), __( 'Hero lead. Thai pages get the number without "+".', 'mcrb' ) ),
		array( 'Scooters from %1$s / day · big scooters from %2$s / day', 'สกู๊ตเตอร์เริ่มต้น %1$s / วัน · บิ๊กสกู๊ตเตอร์เริ่มต้น %2$s / วัน', array( $day, mcrb_price( mcrb_bikes_from_price( 'day', 'big-scooter' ) ?: 900 ) ), __( 'Hero price line.', 'mcrb' ) ),
		array( 'Bangkok motorcycle rental: big bikes and scooters in the courtyard of our shop on Sukhumvit 26', 'เช่ามอเตอร์ไซค์ในกรุงเทพ: บิ๊กไบค์และสกู๊ตเตอร์ในลานจอดรถของร้านเราที่สุขุมวิท 26', array(), __( 'Hero photo alt (0.9.31, client).', 'mcrb' ) ),
		array( 'Bike type', 'ประเภทรถ', array(), __( 'Booking card.', 'mcrb' ) ),
		array( 'from %s', 'เริ่มต้น %s', array(), __( 'Booking card options.', 'mcrb' ) ),
		array( 'Opens WhatsApp with your bike and dates. Our team answers Mon–Sat %s, the night bot takes bookings evenings and Sundays.', 'ระบบจะเปิด WhatsApp พร้อมรุ่นรถและวันที่ของคุณ ทีมงานตอบวันจันทร์–เสาร์ %s ช่วงค่ำและวันอาทิตย์มีบอทรับจองให้', array( mcrb_contact( 'mcrb_hours' ) ), __( 'Booking card note.', 'mcrb' ) ),
		array( 'Since %s', 'ตั้งแต่ %s', array( mcrb_contact( 'mcrb_since' ) ), __( 'Numbers strip value.', 'mcrb' ) ),
		array( 'Pick your ride', 'เลือกรถที่ใช่', array(), __( 'Fleet title.', 'mcrb' ) ),
		array( 'Day', 'รายวัน', array(), __( 'Fleet price switch.', 'mcrb' ) ),
		array( 'Week', 'รายสัปดาห์', array(), __( 'Fleet price switch.', 'mcrb' ) ),
		array( 'Month', 'รายเดือน', array(), __( 'Fleet price switch.', 'mcrb' ) ),
		array( 'All bikes', 'ทั้งหมด', array(), __( 'Fleet tab.', 'mcrb' ) ),
		array( 'See all our motorcycles', 'ดูรถทั้งหมด', array(), __( 'Fleet link.', 'mcrb' ) ),
		array( '· 2 helmets free', '· หมวกกันน็อก 2 ใบฟรี', array(), __( 'Bike card, after the deposit.', 'mcrb' ) ),
		array( 'Learn to ride with us', 'เรียนขับมอเตอร์ไซค์กับเรา', array(), __( 'Riding lessons band title.', 'mcrb' ) ),
		array( 'Private 1-on-1 lessons in Bangkok, bike and helmet included. Automatic or manual, and help to prepare for the practical riding test.', 'คลาสส่วนตัวแบบตัวต่อตัวในกรุงเทพฯ รวมรถและหมวกกันน็อก เลือกได้ทั้งเกียร์ออโต้และเกียร์ธรรมดา พร้อมช่วยเตรียมตัวสอบขับขี่ภาคปฏิบัติ', array(), __( 'Riding lessons band.', 'mcrb' ) ),
		array( 'Automatic', 'เกียร์ออโต้', array(), __( 'Riding lessons band: card title.', 'mcrb' ) ),
		array( 'Manual', 'เกียร์ธรรมดา', array(), __( 'Riding lessons band: card title.', 'mcrb' ) ),
		array( 'Each extra hour (from the 4th)', 'ชั่วโมงถัดไป (ตั้งแต่ชั่วโมงที่ 4)', array(), __( 'Riding lessons band.', 'mcrb' ) ),
		array( 'All about our riding lessons', 'ดูรายละเอียดคลาสเรียนขับ', array(), __( 'Riding lessons band link. My wording.', 'mcrb' ) ),
		array( 'Services', 'บริการ', array(), __( 'Services eyebrow.', 'mcrb' ) ),
		array( 'Everything for riding in Bangkok', 'ครบทุกอย่างสำหรับการขับขี่ในกรุงเทพฯ', array(), __( 'Services title.', 'mcrb' ) ),
		array( 'Motorcycle Rental', 'เช่ามอเตอร์ไซค์', array(), __( 'Service card.', 'mcrb' ) ),
		array( '%s bikes by the day, week or month. Longer rentals cost less per day.', 'รถมากกว่า %s คัน เช่ารายวัน รายสัปดาห์ หรือรายเดือน ยิ่งเช่านานยิ่งถูกลง', array( mcrb_fleet_size() ), __( 'Service card.', 'mcrb' ) ),
		array( 'Big scooters and touring bikes. Bikes of 250cc and above can leave Bangkok.', 'บิ๊กสกู๊ตเตอร์และบิ๊กไบค์ทัวร์ริ่ง รถ 250cc ขึ้นไปออกนอกกรุงเทพฯ ได้', array(), __( 'Service card.', 'mcrb' ) ),
		array( 'Riding Lessons & Test Prep', 'คลาสเรียนขับและเตรียมสอบ', array(), __( 'Service card.', 'mcrb' ) ),
		array( 'Learn on an automatic or a manual bike and prepare for the riding test.', 'เรียนได้ทั้งเกียร์ออโต้และเกียร์ธรรมดา พร้อมเตรียมตัวสอบขับขี่', array(), __( 'Service card.', 'mcrb' ) ),
		array( 'Book, pick up, ride', 'จอง รับรถ ออกเดินทาง', array(), __( 'Steps title.', 'mcrb' ) ),
		array( 'Send your bike and dates. Our team replies %s, the night bot after hours.', 'ส่งรุ่นรถและวันที่ ทีมงานตอบ %s นอกเวลามีบอทรับจอง', array( mcrb_contact( 'mcrb_hours' ) ), __( 'Step 1.', 'mcrb' ) ),
		array( 'Pick up on Sukhumvit 26', 'รับรถที่สุขุมวิท 26', array(), __( 'Step 2 title.', 'mcrb' ) ),
		array( 'Bring your passport (we only take a copy) and the deposit, from ฿2,000. Two helmets and a phone holder are free.', 'นำพาสปอร์ตมาด้วย (เราเก็บแค่สำเนา) และมัดจำเริ่มต้น ฿2,000 หมวกกันน็อก 2 ใบและที่วางโทรศัพท์ฟรี', array(), __( 'Step 2.', 'mcrb' ) ),
		array( 'Ride, then return it', 'ขับเที่ยว แล้วนำรถมาคืน', array(), __( 'Step 3 title.', 'mcrb' ) ),
		array( 'Pay with %s. Need more days? Extend on WhatsApp.', 'ชำระด้วย%s อยากเช่าต่อ แจ้งทาง WhatsApp', array(), __( 'Step 3. The ways to pay come from the Customizer (Thai list on Thai pages).', 'mcrb' ) ),
		array( 'Our shop on Google: %s', 'ร้านของเราบน Google: %s', array( mcrb_shop_name() ), __( 'Reviews box, footer.', 'mcrb' ) ),
		array( 'What do I need to rent a motorbike in Bangkok?', 'ต้องใช้อะไรบ้างในการเช่ามอเตอร์ไซค์ในกรุงเทพฯ?', array(), __( 'Homepage FAQ.', 'mcrb' ) ),
		array( 'A copy of your passport and the deposit (from ฿2,000, more for big bikes). We copy your passport and give it straight back.', 'สำเนาพาสปอร์ตและมัดจำ (เริ่มต้น ฿2,000 บิ๊กไบค์มัดจำสูงกว่า) เราถ่ายสำเนาแล้วคืนพาสปอร์ตทันที', array(), __( 'Homepage FAQ.', 'mcrb' ) ),
		array( 'Are motorbikes allowed outside of Bangkok?', 'นำรถออกนอกกรุงเทพฯ ได้ไหม?', array(), __( 'Homepage FAQ.', 'mcrb' ) ),
		array( 'Yes, on bikes of 250cc and above. Smaller scooters stay in Bangkok.', 'ได้ สำหรับรถ 250cc ขึ้นไป สกู๊ตเตอร์คันเล็กใช้ได้เฉพาะในกรุงเทพฯ', array(), __( 'Homepage FAQ.', 'mcrb' ) ),
		array( 'Do you provide helmets?', 'มีหมวกกันน็อกให้ไหม?', array(), __( 'Homepage FAQ.', 'mcrb' ) ),
		array( 'Yes, two helmets come free with every bike. Kids’ helmets and raincoats are available on request.', 'มี ทุกคันได้หมวกกันน็อก 2 ใบฟรี มีหมวกเด็กและเสื้อกันฝนให้ตามคำขอ', array(), __( 'Homepage FAQ.', 'mcrb' ) ),
		array( 'Do you provide insurance?', 'มีประกันไหม?', array(), __( 'Homepage FAQ.', 'mcrb' ) ),
		array( 'Every bike has the standard compulsory motor insurance required by Thai law (%s).', 'รถทุกคันมีประกันภัยภาคบังคับตามกฎหมาย (%s)', array(), __( 'Homepage FAQ. %s = พ.ร.บ. on Thai pages.', 'mcrb' ) ),
		array( 'All questions', 'ดูคำถามทั้งหมด', array(), __( 'Homepage FAQ link.', 'mcrb' ) ),
		array( 'Visit the shop', 'แวะมาที่ร้าน', array(), __( 'Shop card title.', 'mcrb' ) ),
		array( 'BTS to %s, then a motorbike taxi to Sukhumvit 26 (about 5 min, ~฿20).', 'BTS ลงสถานี %s แล้วต่อวินมอเตอร์ไซค์เข้าสุขุมวิท 26 (ประมาณ 5 นาที ~฿20)', array(), __( 'Shop card.', 'mcrb' ) ),
		array( 'Phrom Phong', 'พร้อมพงษ์', array(), __( 'BTS station.', 'mcrb' ) ),
		array( 'Mon–Sat %s', 'จันทร์–เสาร์ %s', array( mcrb_contact( 'mcrb_hours' ) ), __( 'Top bar.', 'mcrb' ) ),
		array( 'Call %s', 'โทร %s', array(), __( 'Shop card, buttons.', 'mcrb' ) ),
		array( 'Ready to ride Bangkok?', 'พร้อมออกเดินทางในกรุงเทพฯ หรือยัง?', array(), __( 'Last band title.', 'mcrb' ) ),
		array( 'Tell us the bike and your dates. We reply on WhatsApp Mon–Sat %s.', 'บอกรุ่นรถและวันที่ต้องการ ทีมงานตอบทาง WhatsApp วันจันทร์–เสาร์ %s', array( mcrb_contact( 'mcrb_hours' ) ), __( 'Last band.', 'mcrb' ) ),
		array( 'Motorcycle rental in Bangkok since %s.', 'ให้เช่ารถจักรยานยนต์ในกรุงเทพฯ ตั้งแต่ปี %s', array( mcrb_contact( 'mcrb_since' ) ), __( 'Footer.', 'mcrb' ) ),
		array( 'Ways to pay: %s', 'ช่องทางชำระเงิน: %s', array(), __( 'Footer.', 'mcrb' ) ),
		array( 'Call', 'โทร', array(), __( 'Phone bar.', 'mcrb' ) ),
		array( 'Menu', 'เมนู', array(), __( 'Phone menu button (hidden text).', 'mcrb' ) ),
		array( 'Skip to content', 'ข้ามไปยังเนื้อหา', array(), __( 'Keyboard link.', 'mcrb' ) ),
		// Old homepage lines with no Thai on the old site (checked on /th/
		// after the first Apply): the board's Thai, else my wording.
		array( '#1 MOTORCYCLE RENTAL IN BANGKOK SINCE 2013', 'ร้านเช่ามอเตอร์ไซค์อันดับ 1 ในกรุงเทพฯ ตั้งแต่ปี 2013', array(), __( 'Hero pill (old homepage line). Board wording.', 'mcrb' ) ),
		array( 'All our scooters pass their check-ups tests and are also tested upon return every time.', 'สกู๊ตเตอร์ทุกคันผ่านการตรวจเช็กสภาพ และตรวจอีกครั้งทุกครั้งที่นำรถมาคืน', array(), __( 'Why choose us card (old homepage line). My wording.', 'mcrb' ) ),
		array( 'We provide two helmets with each scooter, as well as additional driving lessons and services to help you with getting your own driver\'s license.', 'เรามีหมวกกันน็อก 2 ใบให้กับสกู๊ตเตอร์ทุกคัน พร้อมคลาสเรียนขับและบริการที่ช่วยให้คุณได้ใบขับขี่ของตัวเอง', array(), __( 'Why choose us card (old homepage line). My wording.', 'mcrb' ) ),
		array( 'Sukhumvit 26 Road, 39/4 Soi Atthakrawi 1, Khlong Tan, Khlong Toei, Bangkok 10110', '39/4 ซอยอรรถกระวี 1 ถนนสุขุมวิท 26 คลองตัน คลองเตย กรุงเทพฯ 10110', array(), __( 'Address (Customizer). Board wording.', 'mcrb' ) ),
		array( 'Touring', 'ทัวริ่ง', array(), __( 'Fleet tab on phones, card tag.', 'mcrb' ) ),
		array( 'Scooters', 'สกู๊ตเตอร์', array(), __( 'Fleet tab on phones.', 'mcrb' ) ),
		array( 'Modern Fleet', 'รถใหม่ทันสมัย', array(), __( 'Why choose us card title (old homepage line). Board wording: the old Thai said กองเรือ (a navy fleet).', 'mcrb' ) ),
		array( '700 reviews and rolling! Thanks for sharing the ride.', 'รีวิวกว่า 700 รีวิวและยังเพิ่มขึ้นเรื่อย ๆ! ขอบคุณที่ร่วมเดินทางไปกับเรา', array(), __( 'About our shop: old homepage heading with no Thai. My wording.', 'mcrb' ) ),
		array( 'Map: our shop in Bangkok', 'แผนที่: ร้านของเราในกรุงเทพฯ', array(), __( 'Map title (screen readers).', 'mcrb' ) ),
		// Part 23 (0.4.0): homepage structure A. Lines of the old homepage
		// text (Big Bikes, Accessories, working hours…) keep their old Thai:
		// not listed. "Learn More" is the old button, now printed by the
		// theme (Services, lessons band).
		array( 'Rent, learn and ride', 'เช่า เรียน และออกเดินทาง', array(), __( 'Services title. My wording.', 'mcrb' ) ),
		array( 'Learn More', 'ดูเพิ่มเติม', array(), __( 'Service cards, lessons band (old button).', 'mcrb' ) ),
		array( 'Learn More →', 'ดูเพิ่มเติม →', array(), __( 'Service cards (old button + arrow).', 'mcrb' ) ),
		array( 'Send your bike and dates. The night bot answers after hours.', 'ส่งรุ่นรถและวันที่ นอกเวลาทำการมีบอทตอบให้', array(), __( 'Step 1 (the hours are in Visit the shop). My wording.', 'mcrb' ) ),
		array( 'Need more days? Extend on WhatsApp.', 'อยากเช่าต่อ แจ้งทาง WhatsApp', array(), __( 'Step 3 (the ways to pay are in Payment Methods).', 'mcrb' ) ),
		array( 'WhatsApp night bot %1$s–%2$s and all day Sunday', 'บอท WhatsApp %1$s–%2$s และทั้งวันอาทิตย์', array_values( mcrb_night_bot_hours() ), __( 'Visit the shop: directions line (0.9.41, client 2 Dec 2026).', 'mcrb' ) ),
		array( 'Opening hours', 'เวลาเปิดทำการ', array(), __( 'Visit the shop: info title when the old text has none.', 'mcrb' ) ),
		// 0.4.1: numbers strip labels (the old counters were one line, so
		// these have no old Thai of their own; "Automatic Scooters" and
		// "Manual City Bikes" are also old group headings: their old Thai
		// is used, not listed here).
		array( 'Big Bikes', 'บิ๊กไบค์', array(), __( 'Numbers strip label (old counter). My wording.', 'mcrb' ) ),
		array( 'Central Location', 'ทำเลใจกลางเมือง', array(), __( 'Numbers strip label (old counter). My wording.', 'mcrb' ) ),
		// 0.4.5: review card labels (the review texts and names are never
		// translated: data-no-translation).
		// 0.5.2: "not available" bike pages (electric scooters).
		array( 'Not available right now.', 'ไม่พร้อมให้เช่าในขณะนี้', array(), __( 'Electric scooter pages: notice. My wording.', 'mcrb' ) ),
		array( 'Not available right now', 'ไม่พร้อมให้เช่าในขณะนี้', array(), __( 'Electric scooter pages: side card. My wording.', 'mcrb' ) ),
		array( 'See our manual bikes', 'ดูรถเกียร์ธรรมดาของเรา', array(), __( 'Old bike pages (KSR, ZL 250): link. My wording.', 'mcrb' ) ),
		array( 'See our automatic scooters', 'ดูสกู๊ตเตอร์ออโต้ของเรา', array(), __( 'Electric scooter pages: link. My wording.', 'mcrb' ) ),
		// 0.8.4: homepage strengths band (client, 24 Nov 2026). My wording, MCRB terms (never ฝูงบิน / กองเรือ).
		// 0.8.5: with their values, so the page-text form ("13 years renting
		// in Bangkok") is written too, not only the theme string.
		array( '%d years renting in Bangkok', 'ให้เช่ารถในกรุงเทพฯ มา %d ปี', array( (int) wp_date( 'Y' ) - (int) mcrb_contact( 'mcrb_since' ) ), __( 'Homepage strengths band.', 'mcrb' ) ),
		array( '%s bikes', 'รถ %s คัน', array( mcrb_fleet_size() ), __( 'Homepage strengths band ("60+ bikes").', 'mcrb' ) ),
		array( '%d models, scooters to touring bikes', '%d รุ่น ตั้งแต่สกู๊ตเตอร์ถึงบิ๊กไบค์ทัวริ่ง', array( mcrb_model_count() ), __( 'Homepage strengths band.', 'mcrb' ) ),
		array( 'Up to %scc', 'สูงสุด %scc', array( max( array_merge( array( 0 ), array_map( 'intval', wp_list_pluck( mcrb_get_bikes(), 'engine_cc' ) ) ) ) ), __( 'Homepage strengths band.', 'mcrb' ) ),
		array( 'BMW GS touring bikes', 'บิ๊กไบค์ทัวริ่ง BMW GS', array(), __( 'Homepage strengths band.', 'mcrb' ) ),
		// "Riding lessons": one row only (lesson prices eyebrow, above), also the band's card 5.
		array( 'Why riders choose us', 'ทำไมผู้ขับขี่เลือกเรา', array(), __( 'Homepage strengths band (screen readers).', 'mcrb' ) ),
		array( 'Ask us for the weekly price', 'สอบถามราคารายสัปดาห์', array(), __( 'Rental options card (bike pages), no weekly price.', 'mcrb' ) ),
		array( 'Ask us for the monthly price', 'สอบถามราคารายเดือน', array(), __( 'Rental options card (bike pages), no monthly price.', 'mcrb' ) ),
		array( '/ hour', '/ ชั่วโมง', array(), '' ),
		// 0.8.5: comparison table rows and sections (inc/comparison.php),
		// added below the list (mcrb_comparison_rows()).
		// 0.8.5: Nob's title (approved replacement, client 24 Nov 2026).
		array( 'Scooter Rental Manager', 'ผู้จัดการฝ่ายเช่าสกู๊ตเตอร์', array(), __( 'Our Team: Nob\'s title (was Customer Service). My wording.', 'mcrb' ) ),
		// 0.9.0: retired bike cards in the bike grids.
		array( 'No longer in our fleet', 'ไม่มีให้เช่าแล้ว', array(), __( 'Retired bike card badge (Fino, KSR, ZL 250, NIU…). My wording.', 'mcrb' ) ),
		array( 'Similar: %1$s %2$s / day', 'รุ่นใกล้เคียง: %1$s %2$s / วัน', array(), __( 'Retired bike card: closest fleet bike and its day price. My wording.', 'mcrb' ) ),
		// 0.8.0: old text layouts (inc/layouts.php).
		array( 'Rental options', 'ตัวเลือกการเช่า', array(), __( 'Old price tables, one card (bike pages). My wording.', 'mcrb' ) ),
		// 0.7.4: old bike pages linked from their group page (client, 24 Nov 2026).
		array( 'No longer in our fleet:', 'รุ่นที่ไม่มีให้เช่าแล้ว:', array(), __( 'Automatic scooters / Manual bikes pages: line of old bike pages. My wording.', 'mcrb' ) ),
		array( 'Not available right now:', 'ไม่พร้อมให้เช่าในขณะนี้:', array(), __( 'NIU line under the bike grids (0.9.14, client 27 Nov 2026).', 'mcrb' ) ),
		array( 'See also:', 'ดูเพิ่มเติม:', array(), __( 'Old bike list: a card not in the fleet and not retired (0.9.14).', 'mcrb' ) ),
		array( '(older model)', '(รุ่นเก่า)', array(), __( 'Same line: the old Yamaha Mio page. My wording.', 'mcrb' ) ),
		array( 'Electric scooters', 'สกู๊ตเตอร์ไฟฟ้า', array(), __( 'Our Motorcycles: electric group when the old homepage name is missing. My wording.', 'mcrb' ) ),
		array( 'Electric scooter', 'สกู๊ตเตอร์ไฟฟ้า', array(), __( 'Electric scooter pages: eyebrow. My wording.', 'mcrb' ) ),
		// 0.6.6: the 3 homepage review texts, MRB's live Thai (developer, 23 Nov
		// 2026). Reviewer names stay in Latin script (data-no-translation).
		array( 'Excellent service ! Good prices and the scooters are in great condition.', 'บริการยอดเยี่ยม! ราคาดี และสกู๊ตเตอร์อยู่ในสภาพดีเยี่ยม', array(), __( 'Homepage review (Cyrus Augé). MRB live wording.', 'mcrb' ) ),
		array( 'Very friendly staff, and they have a great selection of bikes for everyone. Very reliable and good prices!', 'พนักงานเป็นมิตรมาก และมีมอเตอร์ไซค์ให้เลือกมากมายสำหรับทุกคน เชื่อถือได้และราคาดี!', array(), __( 'Homepage review (Kani Yeganehdoust). MRB live wording.', 'mcrb' ) ),
		array( 'The guys here are so nice and very easy to deal with. Their English is perfect and it\'s quite convenient to communicate!!!! Thank you so much for the services!', 'พนักงานที่นี่ใจดีและติดต่อได้ง่ายมาก ภาษาอังกฤษของพวกเขาก็ดีเยี่ยม การสื่อสารสะดวกมาก!!!! ขอบคุณมากสำหรับบริการ!', array(), __( 'Homepage review (Shubham Garg). MRB live wording.', 'mcrb' ) ),
		// The floating "Contact Us" button (a plugin, not the theme): page text.
		array( 'Contact Us', 'ติดต่อเรา', array(), __( 'Floating contact button (plugin, bottom left). MRB live wording.', 'mcrb' ) ),
		array( '%d out of 5 stars', '%d จาก 5 ดาว', array(), __( 'Review card stars (screen readers).', 'mcrb' ) ),
		array( 'Review %d', 'รีวิว %d', array(), __( 'Review dots on phones (screen readers).', 'mcrb' ) ),
		// Part 24 (0.5.8): theme labels of the bike, category, contact and
		// booking parts. MRB's repo has no Thai for them (on MRB they are in
		// its TranslatePress database, not in Git): my wording. Not listed:
		// the bike intros and the old page texts (TranslatePress + the client's
		// Google key at the end), staff-only e-mail labels, admin labels, and
		// "Insurance" (an old homepage line: its old Thai stays).
		array( '2 helmets', 'หมวกกันน็อก 2 ใบ', array(), __( 'Bike page: included strip. My wording.', 'mcrb' ) ),
		array( 'Phone holder', 'ที่วางโทรศัพท์', array(), __( 'Bike page: included strip. My wording.', 'mcrb' ) ),
		array( 'free with every bike', 'ฟรีทุกคัน', array(), __( 'Bike page: included strip. My wording.', 'mcrb' ) ),
		array( 'Gasohol 95', 'แก๊สโซฮอล์ 95', array(), __( 'Bike page: included strip. My wording.', 'mcrb' ) ),
		array( 'return with the same level', 'คืนรถด้วยระดับน้ำมันเท่าเดิม', array(), __( 'Bike page: included strip. My wording.', 'mcrb' ) ),
		array( 'What do I need?', 'ต้องเตรียมอะไรบ้าง?', array(), __( 'Bike page: Good to know. My wording.', 'mcrb' ) ),
		array( 'Is insurance included?', 'มีประกันรวมอยู่ไหม?', array(), __( 'Bike page: Good to know. My wording.', 'mcrb' ) ),
		array( 'Can you deliver it?', 'ส่งรถให้ได้ไหม?', array(), __( 'Bike page: Good to know. My wording.', 'mcrb' ) ),
		array( 'Yes: free delivery within 2 km of the shop, for repeat customers. Message us your address.', 'ได้ ส่งรถฟรีในระยะ 2 กม. จากร้าน สำหรับลูกค้าที่เคยเช่ากับเรา ส่งที่อยู่มาให้เราได้เลย', array(), __( 'Bike page: Good to know. My wording.', 'mcrb' ) ),
		array( 'Photo %1$d of %2$d', 'ภาพถ่าย %1$d ของ %2$d', array(), __( 'Bike page: gallery (screen readers). MRB live wording.', 'mcrb' ) ),
		array( 'Rental prices', 'ราคาเช่า', array(), __( 'Bike page: price cards title. My wording.', 'mcrb' ) ),
		array( 'On request', 'สอบถามราคา', array(), __( 'Bike page: price card without a price. My wording.', 'mcrb' ) ),
		array( 'Ask us', 'สอบถามเรา', array(), __( 'Bike page: deposit card without an amount. My wording.', 'mcrb' ) ),
		array( 'Included with the bike', 'สิ่งที่ได้พร้อมรถ', array(), __( 'Bike page: included strip (screen readers). My wording.', 'mcrb' ) ),
		array( 'Specifications', 'ข้อมูลจำเพาะ', array(), __( 'Bike page: specs eyebrow. My wording.', 'mcrb' ) ),
		array( '%s specs', 'ข้อมูลจำเพาะของ %s', array(), __( 'Bike page: specs title (bike name). MRB live wording.', 'mcrb' ) ),
		array( 'Show all %d specs', 'ดูข้อมูลจำเพาะทั้งหมด %d รายการ', array(), __( 'Bike page: specs fold. My wording.', 'mcrb' ) ),
		array( 'Before you ride', 'ก่อนออกขับขี่', array(), __( 'Bike page: Good to know eyebrow. My wording.', 'mcrb' ) ),
		array( 'Good to know', 'ข้อควรรู้', array(), __( 'Bike page: Good to know title. My wording.', 'mcrb' ) ),
		array( 'About this bike', 'เกี่ยวกับรถคันนี้', array(), __( 'Bike page: old text eyebrow. My wording.', 'mcrb' ) ),
		array( 'Ready to ride?', 'พร้อมออกเดินทางหรือยัง?', array(), __( 'Bike page: side card. My wording.', 'mcrb' ) ),
		array( '%s a day', '%s ต่อวัน', array(), __( 'Bike page: side card price. My wording.', 'mcrb' ) ),
		array( 'Ask for a price', 'สอบถามราคา', array(), __( 'Bike page: side card without a price. My wording.', 'mcrb' ) ),
		array( 'Same class', 'ประเภทเดียวกัน', array(), __( 'Bike page: similar bikes eyebrow. My wording.', 'mcrb' ) ),
		array( 'Similar bikes', 'รถที่คล้ายกัน', array(), __( 'Bike page: similar bikes title. My wording.', 'mcrb' ) ),
		array( 'All %s →', 'ดู%sทั้งหมด →', array(), __( 'Bike page: link to the class page ("ดูสกู๊ตเตอร์ออโตเมติกทั้งหมด →"). developer, from MRB live, improved.', 'mcrb' ) ),
		array( 'Questions about the %s?', 'มีคำถามเกี่ยวกับ %s ไหม?', array(), __( 'Bike page: last band title (bike model). My wording.', 'mcrb' ) ),
		array( 'Our team answers on WhatsApp Mon–Sat %s. The night bot takes bookings evenings and Sundays.', 'ทีมงานตอบทาง WhatsApp วันจันทร์–เสาร์ %s ช่วงค่ำและวันอาทิตย์มีบอทรับจอง', array( mcrb_contact( 'mcrb_hours' ) ), __( 'Bike page: last band. My wording.', 'mcrb' ) ),
		array( '%d seat', '%d ที่นั่ง', array(), __( 'Bike page: eyebrow. My wording.', 'mcrb' ) ),
		array( '%d seats', '%d ที่นั่ง', array(), __( 'Bike page: eyebrow. My wording.', 'mcrb' ) ),
		array( 'Book your bike', 'จองรถของคุณ', array(), __( 'Bike page: booking card title. My wording.', 'mcrb' ) ),
		array( 'Hotel or address (optional)', 'โรงแรมหรือที่อยู่ (ไม่บังคับ)', array(), __( 'Bike page: booking card field. My wording.', 'mcrb' ) ),
		array( '✓ 2 helmets + phone holder free', '✓ หมวกกันน็อก 2 ใบ + ที่วางโทรศัพท์ฟรี', array(), __( 'Bike page: booking card checklist. My wording.', 'mcrb' ) ),
		array( '✓ Pay: %s', '✓ ชำระเงิน: %s', array(), __( 'Bike page: booking card checklist (ways to pay). My wording.', 'mcrb' ) ),
		array( 'on request', 'สอบถามราคา', array(), __( 'Bike card without a price. My wording.', 'mcrb' ) ),
		array( 'From %s / day', 'เริ่มต้น %s / วัน', array(), __( 'Category page: hero chip. My wording.', 'mcrb' ) ),
		array( '2 free helmets', 'หมวกกันน็อกฟรี 2 ใบ', array(), __( 'Category page: hero chip. My wording.', 'mcrb' ) ),
		array( 'Bikes and prices', 'รถและราคา', array(), __( 'Category page: fleet (screen readers). My wording.', 'mcrb' ) ),
		array( 'Bike classes', 'ประเภทรถ', array(), __( 'Category page / homepage: class tabs (screen readers). My wording.', 'mcrb' ) ),
		array( 'Rental period', 'ระยะเวลาเช่า', array(), __( 'Day / Week / Month switch (screen readers). My wording.', 'mcrb' ) ),
		array( 'Quick answers', 'คำตอบด่วน', array(), __( 'Category page: side box. My wording.', 'mcrb' ) ),
		array( 'Browse by class', 'เลือกดูตามประเภท', array(), __( 'Our Motorcycles: other classes title. My wording.', 'mcrb' ) ),
		array( 'Other classes', 'ประเภทอื่น ๆ', array(), __( 'Category page: other classes title. My wording.', 'mcrb' ) ),
		array( 'from %s →', 'เริ่มต้น %s →', array(), __( 'Category page: other classes link. My wording.', 'mcrb' ) ),
		array( 'Not sure which one?', 'ยังเลือกไม่ได้?', array(), __( 'Category page: help card. My wording.', 'mcrb' ) ),
		array( 'Tell us your trip on WhatsApp and we will suggest the right bike.', 'เล่าทริปของคุณให้เราฟังทาง WhatsApp แล้วเราจะแนะนำรถที่เหมาะให้', array(), __( 'Category page: help card. My wording.', 'mcrb' ) ),
		array( 'Why a scooter', 'ทำไมต้องสกู๊ตเตอร์', array(), __( 'Category page: old text eyebrow. My wording.', 'mcrb' ) ),
		array( 'Why a big scooter', 'ทำไมต้องบิ๊กสกู๊ตเตอร์', array(), __( 'Category page: old text eyebrow. My wording.', 'mcrb' ) ),
		array( 'Why a touring bike', 'ทำไมต้องบิ๊กไบค์ทัวริ่ง', array(), __( 'Category page: old text eyebrow. My wording.', 'mcrb' ) ),
		array( 'Motorbike rental in Bangkok', 'เช่ามอเตอร์ไซค์ในกรุงเทพฯ', array(), __( 'Our Motorcycles: H1. My wording.', 'mcrb' ) ),
		array( 'About our motorbikes', 'เกี่ยวกับรถของเรา', array(), __( 'Our Motorcycles: old text eyebrow. My wording.', 'mcrb' ) ),
		array( 'Electric scooters – not available right now', 'สกู๊ตเตอร์ไฟฟ้า – ไม่พร้อมให้เช่าในขณะนี้', array(), __( 'Electric group page: list title. My wording.', 'mcrb' ) ),
		array( 'About our electric scooters', 'เกี่ยวกับสกู๊ตเตอร์ไฟฟ้าของเรา', array(), __( 'Electric group page: old text eyebrow. My wording.', 'mcrb' ) ),
		array( 'Our electric scooters are not available right now. Our automatic scooters are just as easy to ride in Bangkok.', 'สกู๊ตเตอร์ไฟฟ้าของเราไม่พร้อมให้เช่าในขณะนี้ สกู๊ตเตอร์ออโต้ของเราก็ขับง่ายในกรุงเทพฯ เช่นกัน', array(), __( 'Electric group page: hero text. My wording.', 'mcrb' ) ),
		array( 'Engine', 'เครื่องยนต์', array(), __( 'Specs label. My wording.', 'mcrb' ) ),
		array( 'Gearbox', 'ระบบเกียร์', array(), __( 'Specs label. My wording.', 'mcrb' ) ),
		array( '249 cc, single-cylinder', '249 ซีซี สูบเดียว', array(), __( 'Specs value (Kawasaki Z250 SL). My wording.', 'mcrb' ) ),
		array( '6-speed manual', 'เกียร์ธรรมดา 6 สปีด', array(), __( 'Specs value (Kawasaki Z250 SL). My wording.', 'mcrb' ) ),
		array( 'How much is the deposit?', 'มัดจำเท่าไหร่?', array(), __( 'Quick answers. My wording.', 'mcrb' ) ),
		array( 'It depends on the bike: ฿2,000 for most scooters, up to ฿50,000 for the BMW GS. Each bike shows its deposit. Bring your passport too: we only take a copy. You get the deposit back when you return the bike.', 'ขึ้นอยู่กับรุ่นรถ: ฿2,000 สำหรับสกู๊ตเตอร์ส่วนใหญ่ สูงสุด ฿50,000 สำหรับ BMW GS รถแต่ละคันแสดงยอดมัดจำไว้ นำพาสปอร์ตมาด้วย เราเก็บแค่สำเนา และคืนมัดจำเมื่อคุณนำรถมาคืน', array(), __( 'Quick answers. My wording.', 'mcrb' ) ),
		array( 'How can I pay?', 'ชำระเงินได้อย่างไร?', array(), __( 'Quick answers. My wording.', 'mcrb' ) ),
		array( 'Are weekly and monthly rentals cheaper?', 'เช่ารายสัปดาห์และรายเดือนถูกกว่าไหม?', array(), __( 'Quick answers. My wording.', 'mcrb' ) ),
		array( 'Yes. For example, a Honda Click is ฿300 a day, ฿1,400 a week or ฿3,000 a month.', 'ถูกกว่า เช่น Honda Click ราคา ฿300 ต่อวัน ฿1,400 ต่อสัปดาห์ หรือ ฿3,000 ต่อเดือน', array(), __( 'Quick answers. My wording.', 'mcrb' ) ),
		array( 'What comes with the bike?', 'ได้อะไรมาพร้อมรถบ้าง?', array(), __( 'Quick answers. My wording.', 'mcrb' ) ),
		array( 'Can you deliver the bike?', 'ส่งรถให้ได้ไหม?', array(), __( 'Quick answers. My wording.', 'mcrb' ) ),
		array( 'Yes: free delivery within 2 km of the shop, for repeat customers. Message us on WhatsApp with your address.', 'ได้ ส่งรถฟรีในระยะ 2 กม. จากร้าน สำหรับลูกค้าที่เคยเช่ากับเรา ส่งที่อยู่มาทาง WhatsApp ได้เลย', array(), __( 'Quick answers. My wording.', 'mcrb' ) ),
		array( 'Our services', 'บริการของเรา', array(), __( 'Standard pages: services box. My wording.', 'mcrb' ) ),
		array( 'More than rentals', 'มากกว่าการเช่ารถ', array(), __( 'Standard pages: services box. My wording.', 'mcrb' ) ),
		array( 'Scooters to big touring bikes, riding lessons, riding test prep and second-hand bikes. All from our shop on Sukhumvit 26.', 'ตั้งแต่สกู๊ตเตอร์ถึงบิ๊กไบค์ทัวริ่ง คลาสเรียนขับ เตรียมสอบใบขับขี่ และรถมือสอง ทั้งหมดที่ร้านของเราย่านสุขุมวิท 26', array(), __( 'Standard pages: services box. My wording.', 'mcrb' ) ),
		array( 'From our rental fleet', 'จากรถให้เช่าของเรา', array(), __( 'Second-hand: eyebrow. My wording.', 'mcrb' ) ),
		array( 'Work with us', 'ร่วมงานกับเรา', array(), __( 'Menu, footer. My wording.', 'mcrb' ) ),
		array( 'We’re hiring', 'เรากำลังรับสมัครงาน', array(), __( 'Work with us: eyebrow. My wording.', 'mcrb' ) ),
		array( 'Quick booking', 'จองด่วน', array(), __( 'Phone bar (screen readers). My wording.', 'mcrb' ) ),
		array( 'Main menu', 'เมนูหลัก', array(), __( 'Menu (screen readers). My wording.', 'mcrb' ) ),
		array( 'Contact us', 'ติดต่อเรา', array(), __( 'Contact page: H1. My wording.', 'mcrb' ) ),
		array( 'Our shop: %s', 'ร้านของเรา: %s', array(), __( 'Contact page: shop name. My wording.', 'mcrb' ) ),
		array( 'Our shop', 'ร้านของเรา', array(), __( 'Contact page: shop card. My wording.', 'mcrb' ) ),
		array( 'Open in Google Maps →', 'เปิดใน Google Maps →', array(), __( 'Contact page: map link. My wording.', 'mcrb' ) ),
		array( 'Phone', 'โทรศัพท์', array(), __( 'Contact page: tile. My wording.', 'mcrb' ) ),
		array( 'Email', 'อีเมล', array(), __( 'Contact page: tile. My wording.', 'mcrb' ) ),
		array( 'Ways to pay', 'ช่องทางชำระเงิน', array(), __( 'Contact page: title. My wording.', 'mcrb' ) ),
		array( 'Plus the deposit, from %s. You get it back when you bring the bike back.', 'พร้อมเงินมัดจำ เริ่มต้น %s ได้คืนเมื่อนำรถมาคืน', array(), __( 'Contact page: three things to know. My wording.', 'mcrb' ) ),
		array( 'Plus the deposit. You get it back when you bring the bike back.', 'พร้อมเงินมัดจำ ได้คืนเมื่อนำรถมาคืน', array(), __( 'Contact page: three things to know. My wording.', 'mcrb' ) ),
		array( 'Message us first', 'ทักเรามาก่อน', array(), __( 'Contact page: three things to know. My wording.', 'mcrb' ) ),
		array( 'Tell us the bike and dates on WhatsApp so it is ready when you arrive.', 'แจ้งรุ่นรถและวันที่ทาง WhatsApp เราจะเตรียมรถไว้ให้พร้อมเมื่อคุณมาถึง', array(), __( 'Contact page: three things to know. My wording.', 'mcrb' ) ),
		array( 'Come Mon–Sat %s', 'มาที่ร้าน วันจันทร์–เสาร์ %s', array( mcrb_contact( 'mcrb_hours' ) ), __( 'Contact page: three things to know (opening hours). My wording.', 'mcrb' ) ),
		array( 'Closed on Sunday. Free delivery within 2 km of the shop, for repeat customers.', 'หยุดวันอาทิตย์ ส่งรถฟรีในระยะ 2 กม. จากร้าน สำหรับลูกค้าที่เคยเช่ากับเรา', array(), __( 'Contact page: three things to know. My wording.', 'mcrb' ) ),
		array( 'Before you come', 'ก่อนมาที่ร้าน', array(), __( 'Contact page: eyebrow. My wording.', 'mcrb' ) ),
		array( 'Three things to know', '3 เรื่องที่ควรรู้', array(), __( 'Contact page: title. My wording.', 'mcrb' ) ),
		array( 'About our shop', 'เกี่ยวกับร้านของเรา', array(), __( 'Contact page: old text eyebrow. My wording.', 'mcrb' ) ),
		array( 'Motorbike rental on Sukhumvit 26', 'เช่ามอเตอร์ไซค์ย่านสุขุมวิท 26', array(), __( 'Contact page: old text title. My wording.', 'mcrb' ) ),
		array( 'Monday – Saturday', 'จันทร์ – เสาร์', array(), __( 'Contact page: hours. My wording.', 'mcrb' ) ),
		array( 'Sunday', 'วันอาทิตย์', array(), __( 'Contact page: hours (0.9.14, client 27 Nov 2026: Sunday closed).', 'mcrb' ) ),
		array( 'Closed', 'หยุด', array(), __( 'Contact page: hours, Sunday.', 'mcrb' ) ),
		array( 'Send your dates. Our team replies Mon–Sat %s, the night bot evenings and Sundays.', 'ส่งวันที่ของคุณ ทีมงานตอบวันจันทร์–เสาร์ %s ช่วงค่ำและวันอาทิตย์มีบอทรับจอง', array( mcrb_contact( 'mcrb_hours' ) ), __( 'How it works, step 1 (0.9.14).', 'mcrb' ) ),
		array( 'We answer on WhatsApp Mon–Sat %s, and our night bot takes bookings evenings and Sundays.', 'เราตอบทาง WhatsApp วันจันทร์–เสาร์ %s และช่วงค่ำกับวันอาทิตย์ บอทกลางคืนรับจองให้', array( mcrb_contact( 'mcrb_hours' ) ), __( 'Text fixes: 24/7 sentence (0.9.14).', 'mcrb' ) ),
		array( 'Opening hours, Monday to Saturday (Sunday closed)', 'เวลาทำการ วันจันทร์–เสาร์ (หยุดวันอาทิตย์)', array(), __( 'Customizer label.', 'mcrb' ) ),
		array( 'WhatsApp night bot', 'บอท WhatsApp กลางคืน', array(), __( 'Contact page: hours. My wording.', 'mcrb' ) ),
		array( '%1$s–%2$s · Sunday all day', '%1$s–%2$s · วันอาทิตย์ทั้งวัน', array_values( mcrb_night_bot_hours() ), __( 'Contact page: night bot hours (0.9.41, client 2 Dec 2026).', 'mcrb' ) ),
		array( 'Common questions', 'คำถามที่พบบ่อย', array(), __( 'Contact page: FAQ title. My wording.', 'mcrb' ) ),
		array( 'See all answers →', 'ดูคำตอบทั้งหมด →', array(), __( 'Contact page: FAQ link. My wording.', 'mcrb' ) ),
		array( 'See the %d answer →', 'ดูคำตอบ %d ข้อ →', array(), __( 'Contact page: FAQ link. My wording.', 'mcrb' ) ),
		array( 'See all %d answers →', 'ดูคำตอบทั้งหมด %d ข้อ →', array(), __( 'Contact page: FAQ link. My wording.', 'mcrb' ) ),
		array( 'Message us on WhatsApp and we will answer.', 'ทักเราทาง WhatsApp แล้วเราจะตอบกลับ', array(), __( 'Contact page: FAQ answer fallback. My wording.', 'mcrb' ) ),
		array( 'See you at the shop', 'แล้วพบกันที่ร้าน', array(), __( 'Contact page: last band. My wording.', 'mcrb' ) ),
		array( 'Message us your dates and we will have the bike ready.', 'ส่งวันที่มาให้เรา แล้วเราจะเตรียมรถไว้ให้', array(), __( 'Contact page: last band. My wording.', 'mcrb' ) ),
		array( 'Send us a request', 'ส่งคำขอถึงเรา', array(), __( 'Contact form: title. My wording.', 'mcrb' ) ),
		array( 'We confirm availability and price by WhatsApp or email. * required', 'เรายืนยันรถว่างและราคาทาง WhatsApp หรืออีเมล * จำเป็นต้องกรอก', array(), __( 'Contact form: intro. My wording.', 'mcrb' ) ),
		array( 'Thank you! Your request has been sent. We usually answer within a few hours.', 'ขอบคุณ! ส่งคำขอเรียบร้อยแล้ว ปกติเราตอบกลับภายในไม่กี่ชั่วโมง', array(), __( 'Contact form: sent. My wording.', 'mcrb' ) ),
		array( 'Sorry, the request could not be sent. Please check the fields or contact us on WhatsApp.', 'ขออภัย ส่งคำขอไม่สำเร็จ กรุณาตรวจสอบข้อมูล หรือติดต่อเราทาง WhatsApp', array(), __( 'Contact form: error. My wording.', 'mcrb' ) ),
		array( 'Leave this empty', 'เว้นช่องนี้ว่างไว้', array(), __( 'Contact form: spam trap (hidden). My wording.', 'mcrb' ) ),
		array( 'I’m interested in', 'ฉันสนใจ', array(), __( 'Contact form: field. My wording.', 'mcrb' ) ),
		array( 'Name *', 'ชื่อ *', array(), __( 'Contact form: field. My wording.', 'mcrb' ) ),
		array( 'Email *', 'อีเมล *', array(), __( 'Contact form: field. My wording.', 'mcrb' ) ),
		array( 'WhatsApp / phone *', 'WhatsApp / โทรศัพท์ *', array(), __( 'Contact form: field. My wording.', 'mcrb' ) ),
		array( 'Country code', 'รหัสประเทศ', array(), __( 'Contact form: field. My wording.', 'mcrb' ) ),
		array( 'Not sure — recommend one', 'ยังไม่แน่ใจ ช่วยแนะนำ', array(), __( 'Contact form: bike choice. My wording.', 'mcrb' ) ),
		array( 'from %s/day', 'เริ่มต้น %s/วัน', array(), __( 'Contact form: bike choice price. My wording.', 'mcrb' ) ),
		array( 'Message', 'ข้อความ', array(), __( 'Contact form: field. My wording.', 'mcrb' ) ),
		array( '(optional)', '(ไม่บังคับ)', array(), __( 'Contact form: field. My wording.', 'mcrb' ) ),
		array( 'Send request', 'ส่งคำขอ', array(), __( 'Contact form: button. My wording.', 'mcrb' ) ),
		// 0.5.9: MRB's live Thai where it is good (developer read motorbikerentalsbangkok.com
		// vs /th/, 23 Nov 2026), so both sites read the same. MRB's Google
		// mistakes are not copied ("Other classes" stays ประเภทอื่น ๆ, not
		// ชั้นเรียนอื่นๆ). Review texts and names stay untranslated.
		array( 'Photo %d', 'รูปภาพ %d', array(), __( 'Visit our shop: photo (screen readers). MRB live wording.', 'mcrb' ) ),
		array( 'We answer Mon–Sat %s.', 'เราตอบวันจันทร์–เสาร์ เวลา %s น.', array( mcrb_contact( 'mcrb_hours' ) ), __( 'FAQ page, standard pages. MRB live wording ("We answer every day 10:00–18:00.").', 'mcrb' ) ),
		array( 'WhatsApp us', 'ติดต่อเราทาง WhatsApp', array(), __( 'FAQ page button. MRB live wording.', 'mcrb' ) ),
		array( 'No answer found for this search.', 'ไม่พบคำตอบสำหรับการค้นหานี้', array(), __( 'FAQ page search. MRB live wording.', 'mcrb' ) ),
		array( 'BTS Sukhumvit Line to', 'รถไฟฟ้า BTS สายสุขุมวิท ไปยัง', array(), __( 'Contact page directions (Customizer "How to get here", line 1, before <b>Phrom Phong</b>). MRB live wording.', 'mcrb' ) ),
		array( 'Motorbike taxi to Sukhumvit 26 (about 5 min, ~฿20), or walk about 25 min', 'นั่งมอเตอร์ไซค์รับจ้างไปสุขุมวิท 26 (ประมาณ 5 นาที ราคาประมาณ 20 บาท) หรือเดินประมาณ 25 นาที', array(), __( 'Contact page directions (Customizer "How to get here", line 2). MRB live wording.', 'mcrb' ) ),
		array( 'Team offline? Use our night bot', 'ทีมออฟไลน์อยู่เหรอ? ใช้บอทกลางคืนของเราสิ', array(), __( 'Night bot popup (Popup Maker content, 18:30–10:00). MRB live wording.', 'mcrb' ) ),
		array( 'START CHATBOT BOOKING', 'เริ่มการจองผ่านแชทบอท', array(), __( 'Night bot popup button. MRB live wording.', 'mcrb' ) ),
		array( 'CLOSE', 'ปิด', array(), __( 'Night bot popup close button. MRB live wording.', 'mcrb' ) ),
		array( 'Yamaha NMAX 155 in front of our shop on Sukhumvit 26', 'Yamaha NMAX 155 หน้าร้านของเราที่สุขุมวิท 26', array(), __( 'Secondhand card photo alt. My wording.', 'mcrb' ) ),
	);
	// 0.8.5: the comparison table's sections and rows (long texts only).
	if ( function_exists( 'mcrb_comparison_rows' ) ) {
		foreach ( mcrb_comparison_rows() as $group ) {
			$rows[] = array( $group[0], $group[1], array(), __( 'Comparison table (Why choose us / top motorcycle): section.', 'mcrb' ) );
			foreach ( $group[2] as $row ) {
				$rows[] = array( $row[0], $row[1], array(), __( 'Comparison table: row (client + Nob, 24 Nov 2026).', 'mcrb' ) );
			}
		}
	}
	// The Second-hand page's own title (menus, breadcrumbs) and its "Page
	// header" H1, when they are not the default "Second-hand motorbikes".
	$sale = mcrb_page_by_slug( 'second-hand-motorbikes' );
	if ( $sale ) {
		foreach ( array_unique( array( $sale->post_title, (string) mcrb_field( 'mcrb_page_title', $sale->ID ) ) ) as $title ) {
			$title = trim( wp_strip_all_tags( (string) $title ) );
			if ( '' !== $title && 'Second-hand motorbikes' !== $title ) {
				$rows[] = array( $title, 'มอเตอร์ไซค์มือสอง', array(), __( 'Second-hand page title as saved.', 'mcrb' ) );
			}
		}
	}
	// 0.6.8: the bike taglines shown above each bike's intro (old homepage
	// text, read by mcrb_homepage_tagline(): page text, not theme strings),
	// as written on the old homepage. Only 10 bikes have one.
	foreach ( mcrb_tagline_rows() as $row ) {
		$rows[] = $row;
	}
	return $rows;
}

/**
 * Thai of the bike taglines (0.6.8): normalised English (lowercase, no
 * leading "the", spaces squeezed) => Thai. My wording, MCRB's terms.
 *
 * @return array<string,string>
 */
function mcrb_tagline_thai_map() {
	return array(
		'best bike for beginners'                    => 'มอเตอร์ไซค์ที่ดีที่สุดสำหรับมือใหม่',
		'comfortable & powerfull'                    => 'นั่งสบายและแรง',
		'comfortable & powerful'                     => 'นั่งสบายและแรง',
		'best bike for beginner manual riders'       => 'มอเตอร์ไซค์ที่ดีที่สุดสำหรับมือใหม่หัดขับรถเกียร์',
		'best bike for intermediate manual riders'   => 'มอเตอร์ไซค์ที่ดีที่สุดสำหรับผู้ขับรถเกียร์ระดับกลาง',
		'touring bike for expert riders'             => 'บิ๊กไบค์ทัวริ่งสำหรับผู้ขับขี่ที่มีประสบการณ์',
		'stronger & bigger touring bike for experts' => 'บิ๊กไบค์ทัวริ่งที่แรงและใหญ่กว่า สำหรับผู้ขับขี่ที่มีประสบการณ์',
		'best & most exclusive touring bike'         => 'บิ๊กไบค์ทัวริ่งที่ดีและพิเศษที่สุด',
		'best electric scooter'                      => 'สกู๊ตเตอร์ไฟฟ้าที่ดีที่สุด',
		'best affordable electric scooter'           => 'สกู๊ตเตอร์ไฟฟ้าที่คุ้มค่าที่สุด',
		'best eco-friendly scooter'                  => 'สกู๊ตเตอร์รักษ์โลกที่ดีที่สุด',
	);
}

/**
 * Normalised tagline key.
 *
 * @param string $text Tagline.
 * @return string
 */
function mcrb_tagline_key( $text ) {
	$text = strtolower( trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' ) ) ) );
	return (string) preg_replace( '/^the /', '', $text );
}

/**
 * Glossary rows of the bike taglines, as written in the old homepage text
 * (both "Best…" and "The best…" when only one is written, since the bike
 * page may show either), with a note naming the bike.
 *
 * @return array<int,array{0:string,1:string,2:array,3:string}>
 */
function mcrb_tagline_rows() {
	if ( ! function_exists( 'mcrb_old_text' ) ) {
		return array();
	}
	$old  = mcrb_old_text();
	$map  = mcrb_tagline_thai_map();
	$rows = array();
	$seen = array();
	foreach ( (array) ( $old['bike_types'] ?? array() ) as $card ) {
		foreach ( (array) ( $card['models'] ?? array() ) as $model ) {
			$tagline = trim( (string) ( $model['tagline'] ?? '' ) );
			$key     = mcrb_tagline_key( $tagline );
			if ( '' === $tagline || ! isset( $map[ $key ] ) ) {
				continue;
			}
			$forms = array( $tagline );
			if ( preg_match( '/^the\s+(.+)$/i', $tagline, $m ) ) {
				$forms[] = ucfirst( $m[1] ); // "The best…" → "Best…".
			} elseif ( preg_match( '/^best\b/i', $tagline ) ) {
				$forms[] = 'The ' . lcfirst( $tagline ); // "Best…" → "The best…".
			}
			foreach ( $forms as $english ) {
				if ( isset( $seen[ $english ] ) ) {
					continue;
				}
				$seen[ $english ] = true;
				/* translators: %s: bike model. */
				$rows[] = array( $english, $map[ $key ], array(), sprintf( __( 'Bike page tagline (%s), from the old homepage. My wording.', 'mcrb' ), $model['name'] ?? '' ) );
			}
		}
	}
	return $rows;
}

/**
 * Old Thai translations of never-translated words, deleted by "Apply Thai
 * glossary" (the logo text and "WhatsApp" were translated before they
 * became plain strings): original => domain ('' = page text).
 *
 * @return array<int,array{0:string,1:string}>
 */
function mcrb_glossary_purge_list() {
	// MCRB: nothing. MRB's list (its old text logo, "Since 2013") would
	// delete old MCRB page translations, and "Since %s" is a numbers strip
	// value here (rule 5: nothing is deleted without a backup).
	return array();
}

/**
 * Deletes the Thai translations of mcrb_glossary_purge_list().
 *
 * @param array $trp mcrb_glossary_trp().
 * @return int Rows deleted.
 */
function mcrb_glossary_purge( $trp ) {
	global $wpdb;
	$deleted = 0;
	foreach ( mcrb_glossary_purge_list() as $item ) {
		list( $original, $domain ) = $item;
		if ( '' === $domain ) {
			$deleted += (int) $wpdb->delete( $trp['dictionary'], array( 'original' => $original ), array( '%s' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			continue;
		}
		$query = $trp['query'];
		if ( method_exists( $query, 'get_gettext_string_rows_by_original' ) ) {
			foreach ( (array) $query->get_gettext_string_rows_by_original( array( $original ), $trp['lang'] ) as $row ) {
				if ( $domain === (string) ( $row['domain'] ?? $row['tt_domain'] ?? '' ) ) {
					$deleted += (int) $wpdb->delete( $trp['gettext'], array( 'id' => (int) $row['id'] ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				}
			}
		}
	}
	return $deleted;
}

/**
 * Puts values into a template ("%s", "%1$s"… and "%%"), without sprintf
 * (a template may end with a lone "%", as in "Save %s%").
 *
 * @param string $template Template.
 * @param array  $values   Values.
 * @return string
 */
function mcrb_glossary_fill( $template, $values ) {
	foreach ( array_values( $values ) as $i => $value ) {
		$template = str_replace( '%' . ( $i + 1 ) . '$s', (string) $value, $template );
	}
	foreach ( $values as $value ) {
		$pos = strpos( $template, '%s' );
		if ( false !== $pos ) {
			$template = substr_replace( $template, (string) $value, $pos, 2 );
		}
	}
	return str_replace( '%%', '%', $template );
}

/**
 * TranslatePress parts needed here, or an error message.
 *
 * @return array{query:object,lang:string,gettext:string,dictionary:string}|string
 */
function mcrb_glossary_trp() {
	if ( ! class_exists( 'TRP_Translate_Press' ) ) {
		return __( 'TranslatePress is not active.', 'mcrb' );
	}
	$trp      = TRP_Translate_Press::get_trp_instance();
	$settings = $trp->get_component( 'settings' )->get_settings();
	$query    = $trp->get_component( 'query' );
	$thai     = '';
	foreach ( (array) ( $settings['translation-languages'] ?? array() ) as $code ) {
		if ( 0 === strpos( strtolower( (string) $code ), 'th' ) && $code !== $settings['default-language'] ) {
			$thai = (string) $code;
		}
	}
	if ( '' === $thai || ! $query ) {
		return __( 'Thai is not a TranslatePress language.', 'mcrb' );
	}
	return array(
		'query'      => $query,
		'lang'       => $thai,
		'gettext'    => $query->get_gettext_table_name( $thai ),
		'dictionary' => $query->get_table_name( $thai ),
	);
}

/**
 * The forms an English text can have in the page-text dictionary: as
 * written, and HTML-escaped as the theme prints it ("&" → "&amp;",
 * apostrophes → "&#039;").
 *
 * @param string $text English as shown.
 * @return string[]
 */
function mcrb_glossary_forms( $text ) {
	$text = trim( (string) $text );
	return array_values(
		array_unique(
			array(
				$text,
				esc_html( $text ),
				htmlspecialchars( $text, ENT_NOQUOTES, 'UTF-8', false ),
			)
		)
	);
}

/**
 * IDs of the page-text dictionary rows whose English is one of $forms.
 *
 * @param array    $trp   mcrb_glossary_trp().
 * @param string[] $forms English forms.
 * @return int[]
 */
function mcrb_glossary_dictionary_ids( $trp, $forms ) {
	global $wpdb;
	$ids = array();
	foreach ( (array) $trp['query']->get_string_ids( $forms, $trp['lang'] ) as $string ) {
		$ids[] = (int) ( is_object( $string ) ? $string->id : ( $string['id'] ?? 0 ) );
	}
	$marks = implode( ',', array_fill( 0, count( $forms ), '%s' ) );
	$ids   = array_merge( $ids, array_map( 'intval', (array) $wpdb->get_col( $wpdb->prepare( 'SELECT id FROM `' . esc_sql( $trp['dictionary'] ) . "` WHERE original IN ($marks)", $forms ) ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	return array_values( array_unique( array_filter( $ids ) ) );
}

/**
 * Saves the glossary.
 *
 * @return array<int,array{en:string,th:string,gettext:string,dictionary:string,note:string}>|string Rows, or an error.
 */
function mcrb_apply_thai_glossary() {
	global $wpdb;
	$trp = mcrb_glossary_trp();
	if ( is_string( $trp ) ) {
		return $trp;
	}
	$query    = $trp['query'];
	$reviewed = method_exists( $query, 'get_constant_human_reviewed' ) ? (int) $query->get_constant_human_reviewed() : 2;
	$rows     = array();
	// Undo: every row as it was before the FIRST Apply since the last Undo
	// (a second Apply keeps the older value of a row it changes again).
	$backup = array();
	foreach ( (array) get_option( 'mcrb_thai_glossary_backup', array() ) as $saved ) {
		if ( isset( $saved['table'], $saved['id'] ) ) {
			$backup[ $saved['table'] . ':' . $saved['id'] ] = $saved;
		}
	}
	$keep     = static function ( $table, $id, $inserted = false ) use ( $wpdb, &$backup ) {
		$key = $table . ':' . $id;
		if ( isset( $backup[ $key ] ) ) {
			return;
		}
		$old            = $wpdb->get_row( $wpdb->prepare( 'SELECT translated, status FROM `' . esc_sql( $table ) . '` WHERE id = %d', $id ), ARRAY_A ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared
		$backup[ $key ] = array(
			'table'      => $table,
			'id'         => (int) $id,
			'translated' => $inserted || ! $old ? '' : (string) $old['translated'],
			'status'     => $inserted || ! $old ? 0 : (int) $old['status'],
		);
	};
	foreach ( mcrb_thai_glossary() as $entry ) {
		list( $en, $th, $values, $note ) = $entry;
		$row = array(
			'en'         => $en,
			'th'         => $th,
			'gettext'    => __( 'not found', 'mcrb' ),
			'dictionary' => __( 'not found', 'mcrb' ),
			'note'       => $note,
		);
		if ( '' === trim( (string) $en ) ) {
			continue;
		}
		// Never save a Thai string whose printf placeholders differ from the
		// English (a broken "%s" stops the page with a PHP error).
		if ( ! mcrb_placeholders_match( $en, $th ) ) {
			$row['gettext']    = __( 'skipped: placeholders differ', 'mcrb' );
			$row['dictionary'] = $row['gettext'];
			$rows[]            = $row;
			continue;
		}

		// 1. Theme string (gettext), by the English template, domain "mcrb".
		$ids = array();
		if ( method_exists( $query, 'get_gettext_string_rows_by_original' ) ) {
			foreach ( (array) $query->get_gettext_string_rows_by_original( array( $en ), $trp['lang'] ) as $found ) {
				$domain = (string) ( $found['domain'] ?? $found['tt_domain'] ?? '' );
				if ( 'mcrb' === $domain && empty( $found['plural_form'] ) ) {
					$ids[] = (int) $found['id'];
				}
			}
		} else {
			$ids = array_map( 'intval', (array) $wpdb->get_col( $wpdb->prepare( 'SELECT id FROM `' . esc_sql( $trp['gettext'] ) . '` WHERE original = %s AND domain = %s', $en, 'mcrb' ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared
		}
		foreach ( $ids as $id ) {
			$keep( $trp['gettext'], $id );
			$wpdb->update( $trp['gettext'], array( 'translated' => $th, 'status' => $reviewed ), array( 'id' => $id ), array( '%s', '%d' ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
		if ( $ids ) {
			$row['gettext'] = __( 'saved', 'mcrb' );
		}

		// 2. Page text (dictionary), by the English as shown, always too: a
		// string TranslatePress translated as page text (before it was a
		// theme string, or HTML-escaped: "Riding lessons &amp; test prep")
		// kept Google's Thai when only the theme string was saved. Every
		// form of the English is overwritten; when none exists yet, the row
		// is inserted, so no old machine translation is left in place.
		$has_placeholder = (bool) preg_match( '/%(?:\d+\$)?[sd]/', $en );
		if ( $has_placeholder && ! $values ) {
			$row['dictionary'] = __( 'number changes: theme string only', 'mcrb' );
		} else {
			$shown_en = mcrb_glossary_fill( $en, $values );
			$shown_th = mcrb_glossary_fill( $th, $values );
			$forms    = mcrb_glossary_forms( $shown_en );
			$found    = mcrb_glossary_dictionary_ids( $trp, $forms );
			$inserted = false;
			if ( ! $found ) {
				$query->insert_strings( $forms, $trp['lang'] );
				$found    = mcrb_glossary_dictionary_ids( $trp, $forms );
				$inserted = (bool) $found;
			}
			foreach ( $found as $id ) {
				$keep( $trp['dictionary'], $id, $inserted );
				$wpdb->update( $trp['dictionary'], array( 'translated' => $shown_th, 'status' => $reviewed ), array( 'id' => $id ), array( '%s', '%d' ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			}
			if ( $found ) {
				/* translators: %d: rows. */
				$row['dictionary'] = $inserted ? __( 'inserted', 'mcrb' ) : sprintf( _n( 'saved (%d row)', 'saved (%d rows)', count( $found ), 'mcrb' ), count( $found ) );
			}
		}
		$rows[] = $row;
	}
	if ( $backup ) {
		update_option( 'mcrb_thai_glossary_backup', array_values( $backup ), false );
	}
	if ( function_exists( 'wp_cache_flush_group' ) ) {
		wp_cache_flush_group( 'trp' );
	}
	return $rows;
}

/**
 * Undo of "Apply Thai glossary" (all Applies since the last Undo): every
 * TranslatePress row changed gets the Thai and status it had before the
 * first Apply back; rows inserted are emptied (status 0 = not translated).
 *
 * @return int Rows restored.
 */
function mcrb_undo_thai_glossary() {
	global $wpdb;
	$backup = get_option( 'mcrb_thai_glossary_backup' );
	if ( ! is_array( $backup ) || ! $backup ) {
		return 0;
	}
	$n = 0;
	foreach ( $backup as $row ) {
		if ( empty( $row['table'] ) || empty( $row['id'] ) || 0 !== strpos( (string) $row['table'], $wpdb->prefix . 'trp_' ) ) {
			continue;
		}
		$n += (int) $wpdb->update( $row['table'], array( 'translated' => (string) $row['translated'], 'status' => (int) $row['status'] ), array( 'id' => (int) $row['id'] ), array( '%s', '%d' ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}
	delete_option( 'mcrb_thai_glossary_backup' );
	if ( function_exists( 'wp_cache_flush_group' ) ) {
		wp_cache_flush_group( 'trp' );
	}
	return $n;
}

/**
 * The section on the Tools page.
 *
 * @param array|string|int|null $result Result of mcrb_apply_thai_glossary(), int = rows undone, null = not run.
 */
function mcrb_thai_glossary_section( $result ) {
	$trp = mcrb_glossary_trp();
	?>
	<hr>
	<h2 id="mcrb-thai-glossary"><?php esc_html_e( 'Thai glossary', 'mcrb' ); ?></h2>
	<p><?php esc_html_e( 'Saves the theme’s Thai wording into TranslatePress (English → Thai) as human reviewed, overwriting Google’s translations: theme strings by their English template (the number is put in after translation), and always the page text too (every form of the English, also HTML-escaped; "inserted" = the page-text row did not exist yet and was added, so no old Google Thai is left). Theme string "not found": open the Thai pages once (TranslatePress records the strings), then click again. Safe to run again.', 'mcrb' ); ?></p>
	<?php if ( is_string( $trp ) ) : ?>
		<div class="notice notice-warning inline"><p><?php echo esc_html( $trp ); ?></p></div>
	<?php endif; ?>
	<form method="post" action="#mcrb-thai-glossary">
		<?php wp_nonce_field( 'mcrb_thai_glossary', 'mcrb_glossary_nonce' ); ?>
		<?php submit_button( __( 'Apply Thai glossary', 'mcrb' ), 'secondary', 'mcrb_glossary_run', false, is_string( $trp ) ? array( 'disabled' => 'disabled' ) : array() ); ?>
		<?php if ( get_option( 'mcrb_thai_glossary_backup' ) ) : ?>
			<?php submit_button( __( 'Undo (back to before the first Apply)', 'mcrb' ), 'secondary', 'mcrb_glossary_undo', false ); ?>
		<?php endif; ?>
	</form>
	<p class="description"><?php esc_html_e( 'The table below is the preview: exactly what Apply writes. Apply saves a backup of every row it changes (the value from before the first Apply is kept); Undo puts them all back.', 'mcrb' ); ?></p>
	<?php if ( is_int( $result ) ) : ?>
		<div class="notice notice-success inline"><p>
			<?php
			/* translators: %d: rows. */
			echo esc_html( sprintf( __( 'Undone: %d rows restored. Purge Breeze + Varnish + Object Cache now.', 'mcrb' ), $result ) );
			?>
		</p></div>
		<?php $result = null; ?>
	<?php elseif ( is_string( $result ) ) : ?>
		<div class="notice notice-error inline"><p><?php echo esc_html( $result ); ?></p></div>
	<?php elseif ( is_array( $result ) ) : ?>
		<div class="notice notice-info inline"><p><strong><?php esc_html_e( 'Purge Breeze + Varnish + Object Cache now.', 'mcrb' ); ?></strong></p></div>
	<?php endif; ?>
	<table class="widefat striped">
		<thead>
			<tr>
				<th><?php esc_html_e( 'English', 'mcrb' ); ?></th>
				<th><?php esc_html_e( 'Thai', 'mcrb' ); ?></th>
				<?php if ( is_array( $result ) ) : ?>
					<th><?php esc_html_e( 'Theme string', 'mcrb' ); ?></th>
					<th><?php esc_html_e( 'Page text', 'mcrb' ); ?></th>
				<?php endif; ?>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( is_array( $result ) ? $result : array_map( static function ( $e ) { return array( 'en' => $e[0], 'th' => $e[1], 'note' => $e[3] ); }, mcrb_thai_glossary() ) as $mcrb_row ) : ?>
				<tr>
					<td><code><?php echo esc_html( $mcrb_row['en'] ); ?></code><?php echo '' !== $mcrb_row['note'] ? '<br><span class="description">' . esc_html( $mcrb_row['note'] ) . '</span>' : ''; ?></td>
					<td lang="th"><?php echo esc_html( $mcrb_row['th'] ); ?></td>
					<?php if ( is_array( $result ) ) : ?>
						<td><?php echo esc_html( $mcrb_row['gettext'] ); ?></td>
						<td><?php echo esc_html( $mcrb_row['dictionary'] ); ?></td>
					<?php endif; ?>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Thai URL of a page of this site (TranslatePress's URL converter, else
 * "/th" after the home path).
 *
 * @param string $url  English URL.
 * @param string $lang TranslatePress language code.
 * @return string
 */
function mcrb_thai_url( $url, $lang ) {
	if ( class_exists( 'TRP_Translate_Press' ) ) {
		$converter = TRP_Translate_Press::get_trp_instance()->get_component( 'url_converter' );
		if ( $converter && method_exists( $converter, 'get_url_for_language' ) ) {
			return (string) $converter->get_url_for_language( $lang, $url, '' );
		}
	}
	$home = untrailingslashit( home_url() );
	return $home . '/th' . substr( $url, strlen( $home ) );
}

/**
 * "Thai leftovers check": opens the Thai homepage, automatic scooters, the
 * Honda Click page and the contact page in hidden frames (same site, your
 * logged-in browser, so it also works behind the staging password) and
 * lists every text or label that has no Thai letter and is not marked
 * data-no-translation (bike names, prices, phones… are). Nothing is saved.
 */
function mcrb_thai_leftovers_section() {
	$trp = mcrb_glossary_trp();
	if ( is_string( $trp ) ) {
		return;
	}
	$contact = mcrb_page_url( MCRB_CONTACT_SLUG ); // MCRB: /rent-a-motorcycle-now/.
	$pages   = array_filter(
		array(
			__( 'Homepage', 'mcrb' )               => home_url( '/' ),
			__( 'Automatic scooters', 'mcrb' )     => mcrb_page_url( 'automatic-scooter' ),
			__( 'Honda Click 125', 'mcrb' )        => mcrb_page_url( 'rent-honda-click-in-bangkok' ),
			__( 'Contact page', 'mcrb' )           => '' !== $contact ? $contact : mcrb_contact_page_url(),
		)
	);
	$urls = array();
	foreach ( $pages as $label => $url ) {
		$urls[] = array(
			'label' => $label,
			'url'   => add_query_arg( 'mcrb_check', time(), mcrb_thai_url( $url, $trp['lang'] ) ),
		);
	}
	?>
	<h3 id="mcrb-thai-leftovers"><?php esc_html_e( 'Thai leftovers check', 'mcrb' ); ?></h3>
	<p><?php esc_html_e( 'Lists every text and label still in English on the Thai homepage, automatic scooters, Honda Click and contact pages (no Thai letter, not marked "never translate"; brand words like WhatsApp, Google, BMW alone are skipped). Fix them in TranslatePress (Translate Page) or add them to the glossary. Nothing is saved.', 'mcrb' ); ?></p>
	<p><button type="button" class="button" id="mcrb-leftovers-run"><?php esc_html_e( 'Check the Thai pages', 'mcrb' ); ?></button> <span id="mcrb-leftovers-status" class="description"></span></p>
	<div id="mcrb-leftovers-out"></div>
	<script>
	(function () {
		var pages = <?php echo wp_json_encode( $urls ); ?>;
		var btn = document.getElementById('mcrb-leftovers-run');
		var out = document.getElementById('mcrb-leftovers-out');
		var status = document.getElementById('mcrb-leftovers-status');
		var brands = /^(?:[\s\d.,:;·•|/+\-–—()★☆%฿×→←↓#&@!?'"“”’]|WhatsApp|Google|BMW|GSA?|Honda|Yamaha|Kawasaki|Versys|BTS|MRT|Sukhumvit|Soi|Atthakrawi|Phrom|Phong|Visa|Mastercard|Wise|Revolut|Por Ror Bor|Gasohol|EN|TH|cc|km|MCRB|PCX|NMAX|ADV|XMAX|TMAX|X-ADV|FAQ|OK)*$/i;
		var thai = /[฀-๿]/;
		var latin = /[A-Za-z]{2,}/;
		function english(text) {
			text = text.replace(/\s+/g, ' ').trim();
			return text && latin.test(text) && !thai.test(text) && !brands.test(text) ? text : '';
		}
		function skip(el) {
			return !el || el.closest('script,style,noscript,template,#wpadminbar,[data-no-translation],.trp-language-switcher,#trp-floater-ls,.editor-note,svg');
		}
		function scan(doc) {
			var found = [];
			var walker = doc.createTreeWalker(doc.body, NodeFilter.SHOW_TEXT);
			var node;
			while ((node = walker.nextNode())) {
				var text = english(node.nodeValue);
				if (text && !skip(node.parentElement)) {
					var p = node.parentElement;
					found.push([text, p.tagName.toLowerCase() + (p.className && typeof p.className === 'string' ? '.' + p.className.trim().split(/\s+/)[0] : '')]);
				}
			}
			doc.querySelectorAll('[alt],[title],[placeholder],[aria-label]').forEach(function (el) {
				if (skip(el)) { return; }
				['alt', 'title', 'placeholder', 'aria-label'].forEach(function (a) {
					var text = el.hasAttribute(a) ? english(el.getAttribute(a)) : '';
					if (text) { found.push([text, el.tagName.toLowerCase() + '[' + a + ']']); }
				});
			});
			return found;
		}
		function load(page) {
			return new Promise(function (resolve) {
				var frame = document.createElement('iframe');
				frame.style.cssText = 'position:absolute;left:-9999px;width:1280px;height:900px';
				frame.onload = function () {
					var rows = [];
					try { rows = scan(frame.contentDocument); } catch (e) { rows = [['(could not read the page)', '']]; }
					frame.remove();
					resolve({ page: page, rows: rows });
				};
				frame.src = page.url;
				document.body.appendChild(frame);
			});
		}
		function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
		btn.addEventListener('click', function () {
			btn.disabled = true;
			out.innerHTML = '';
			var html = '';
			var i = 0;
			var next = function () {
				if (i >= pages.length) {
					out.innerHTML = html;
					status.textContent = '';
					btn.disabled = false;
					return;
				}
				var page = pages[i++];
				status.textContent = page.label + '…';
				load(page).then(function (res) {
					var seen = {};
					res.rows.forEach(function (r) { var k = r[0]; if (!seen[k]) { seen[k] = { where: r[1], n: 0 }; } seen[k].n++; });
					var keys = Object.keys(seen);
					html += '<h4>' + esc(res.page.label) + ' · <a href="' + esc(res.page.url) + '" target="_blank" rel="noopener">' + esc(res.page.url) + '</a> · ' + keys.length + '</h4>';
					html += keys.length ? '<table class="widefat striped"><thead><tr><th>English still shown</th><th>Where</th><th>×</th></tr></thead><tbody>' + keys.map(function (k) { return '<tr><td>' + esc(k) + '</td><td><code>' + esc(seen[k].where) + '</code></td><td>' + seen[k].n + '</td></tr>'; }).join('') + '</tbody></table>' : '<p>None.</p>';
					next();
				});
			};
			next();
		});
	})();
	</script>
	<?php
}

/*
 * "Fix Thai words": Google translated "bike" as จักรยาน (bicycle) and the
 * rental deposit as ฝากเงิน (a bank deposit). Lists every Thai text with
 * จักรยาน not followed by ยนต์ (รถจักรยานยนต์ is right and is kept),
 * สกูตเตอร์, ฝากเงิน, หนังสือเดินทาง, "Por Ror Bor", การขี่ม้า (horse riding),
 * รับสินค้า (picking up goods), ต่ออายุสมาชิกรายเดือน (a membership), or a space between
 * a Thai character and มอเตอร์ไซค์ (Google's spaces around the placeholder
 * of an excluded word: "มือสอง มอเตอร์ไซค์"), with the fixed Thai,
 * wherever it is stored: every TranslatePress Thai table (page text of
 * pages and blog posts with their titles and excerpts, menus, theme
 * strings) and Thai text written in posts or post meta (Rank Math title…).
 * Ticked rows are saved (TranslatePress rows as human reviewed); "Undo
 * all fixes" puts the old text back.
 *
 * Blog posts opened in Thai after an earlier fix were machine-translated
 * again by Google (with จักรยาน): new machine translations now get the
 * right Thai words (mcrb_thai_mt_words(), inc/languages.php), and the old
 * ones are listed here.
 */

/** Option: the text before "Fix Thai words" (for Undo). */
define( 'MCRB_THAI_FIX_BACKUP', 'mcrb_thai_fix_backup' );

/**
 * Wrong Thai → right Thai, in context: [Thai regex, replacement, English
 * regex the original must match ('' = any), English regex it must NOT
 * match ('' = none), needs an English original?]. Rows of posts / post
 * meta have no English: only the rules that do not need one apply there.
 *
 * MCRB 0.6.8: context added (developer, 23 Nov 2026: Google machine
 * translation on staging), plus กองเรือ ("fleet") and ชั้นเรียน ("class").
 * Every pattern is in docs/mrb-thai-fixes.md.
 *
 * @return array<int,array{0:string,1:string,2:string,3:string,4:bool}>
 */
function mcrb_thai_fix_rules() {
	$bike = '/\b(?:bikes?|motor\s?bikes?|motorcycles?|scooters?|big\s?bikes?|touring)\b/i';
	return array(
		// "bike" as a bicycle.
		array( '/รถจักรยาน(?!ยนต์)/u', 'รถมอเตอร์ไซค์', $bike, '/\b(?:bicycles?|cycling|pedal)\b/i', false ),
		array( '/จักรยาน(?!ยนต์)/u', 'มอเตอร์ไซค์', $bike, '/\b(?:bicycles?|cycling|pedal)\b/i', false ),
		array( '/สกูตเตอร์/u', 'สกู๊ตเตอร์', '', '', false ),
		// "deposit" as a bank deposit.
		array( '/เงินฝาก|ฝากเงิน/u', 'มัดจำ', '/deposit/i', '/\bbank\b/i', false ),
		array( '/หนังสือเดินทาง/u', 'พาสปอร์ต', '', '', false ),
		array( '/Por Ror Bor/u', 'พ.ร.บ.', '', '', false ),
		array( '/ซิตี้ไบค์/u', 'รถเกียร์', '', '', false ), // "City bikes" are now "Manual bikes".
		// "Riding lessons" as horse riding (longest first).
		array( '/บทเรียนการขี่ม้า/u', 'คลาสเรียนขับ', '', '/\bhorses?\b/i', false ),
		array( '/การขี่ม้า/u', 'การขับขี่', '', '/\bhorses?\b/i', false ),
		// "Pick-up" as picking up goods, "monthly riders can extend" as a membership.
		array( '/รับสินค้า/u', 'รับรถ', '', '', false ),
		array( '/ต่ออายุสมาชิกรายเดือน/u', 'ต่อเวลาเช่าเป็นรายเดือน', '', '', false ),
		// "Fleet" as a navy fleet (กองเรือ): the whole fleet / our bikes.
		array( '/กองเรือ(?:ที่)?ทันสมัย/u', 'รถใหม่ทันสมัย', '/\bmodern\s+fleet\b/i', '', true ),
		array( '/กองเรือ(?:ทั้งหมด)?/u', 'รถทั้งหมด', '/\b(?:whole|entire|full|all)\b[^.]*\bfleet\b|\bfleet\b[^.]*\ball\b/i', '', true ),
		array( '/กองเรือ(?:ของเรา)?/u', 'รถของเรา', '/\bfleet\b/i', '', true ),
		// "Fleet" as an air squadron (ฝูงบิน), 0.7.6: "No longer in our fleet" →
		// "ไม่มีอยู่ในฝูงบินของเรา" (developer, 24 Nov 2026).
		array( '/ฝูงบิน(?:ทั้งหมด)?/u', 'รถทั้งหมด', '/\b(?:whole|entire|full|all)\b[^.]*\bfleet\b|\bfleet\b[^.]*\ball\b/i', '', true ),
		array( '/ฝูงบิน(?:ของเรา)?/u', 'รถของเรา', '/\bfleet\b/i', '', true ),
		// "Class" as a school class (ชั้นเรียน): a lesson → คลาสเรียน, a bike class → ประเภท.
		array( '/ชั้นเรียน/u', 'คลาสเรียน', '/\b(?:lessons?|course|driving\s+class(?:es)?|riding\s+class(?:es)?|training)\b/i', '', true ),
		array( '/ชั้นเรียน/u', 'ประเภท', '/\bclass(?:es)?\b/i', '/\b(?:lessons?|course|driving|riding|training)\b/i', true ),
		// "มือสอง มอเตอร์ไซค์" → "มือสองมอเตอร์ไซค์" (Google's spaces around a placeholder).
		array( mcrb_thai_word_space_pattern(), '', '', '', false ),
	);
}

/**
 * Wrong Thai → right Thai (regular expressions), without context (kept for
 * older callers).
 *
 * @return array<string,string>
 */
function mcrb_thai_fix_patterns() {
	$out = array();
	foreach ( mcrb_thai_fix_rules() as $rule ) {
		if ( ! $rule[4] && ! isset( $out[ $rule[0] ] ) ) {
			$out[ $rule[0] ] = $rule[1];
		}
	}
	return $out;
}

/**
 * Words searched with LIKE before the exact check.
 *
 * @return string[]
 */
function mcrb_thai_fix_terms() {
	return array( 'จักรยาน', 'สกูตเตอร์', 'ฝากเงิน', 'เงินฝาก', 'หนังสือเดินทาง', 'Por Ror Bor', 'ซิตี้ไบค์', 'การขี่ม้า', 'รับสินค้า', 'ต่ออายุสมาชิกรายเดือน', 'กองเรือ', 'ฝูงบิน', 'ชั้นเรียน', ' มอเตอร์ไซค์', 'มอเตอร์ไซค์ ', "\u{00A0}มอเตอร์ไซค์", "มอเตอร์ไซค์\u{00A0}" );
}

/**
 * The fixed Thai, in the context of its English original.
 *
 * @param string $thai    Thai.
 * @param string $english English original ('' = none: posts, post meta).
 * @return string
 */
function mcrb_thai_fix_text( $thai, $english = '' ) {
	$thai    = (string) $thai;
	$english = trim( wp_strip_all_tags( (string) $english ) );
	foreach ( mcrb_thai_fix_rules() as $rule ) {
		if ( '' === $english ) {
			if ( $rule[4] ) {
				continue; // Needs the English to know what was meant.
			}
		} else {
			if ( '' !== $rule[2] && ! preg_match( $rule[2], $english ) ) {
				continue;
			}
			if ( '' !== $rule[3] && preg_match( $rule[3], $english ) ) {
				continue;
			}
		}
		$thai = (string) preg_replace( $rule[0], $rule[1], $thai );
	}
	return $thai;
}

/**
 * SQL "(col LIKE %s OR col LIKE %s …)" with its values.
 *
 * @param string $column Column.
 * @return array{0:string,1:string[]}
 */
function mcrb_thai_fix_like( $column ) {
	global $wpdb;
	$parts  = array();
	$values = array();
	foreach ( mcrb_thai_fix_terms() as $term ) {
		$parts[]  = $column . ' LIKE %s';
		$values[] = '%' . $wpdb->esc_like( $term ) . '%';
	}
	return array( '(' . implode( ' OR ', $parts ) . ')', $values );
}

/**
 * Every TranslatePress table with Thai translations: the page text
 * dictionary, the theme / plugin strings (gettext), and any other trp_
 * table for Thai with a "translated" column (an older dictionary if the
 * default language code changed, add-on tables…).
 *
 * @param array $trp mcrb_glossary_trp().
 * @return array<string,array{0:string,1:string}> Key prefix => [table, label].
 */
function mcrb_thai_fix_tables( $trp ) {
	global $wpdb;
	$tables = array(
		'd' => array( $trp['dictionary'], __( 'TranslatePress page text (pages, posts, titles, excerpts)', 'mcrb' ) ),
		'g' => array( $trp['gettext'], __( 'TranslatePress theme / plugin string', 'mcrb' ) ),
	);
	$i = 0;
	foreach ( (array) $wpdb->get_col( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $wpdb->prefix . 'trp_' ) . '%' ) ) as $table ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( in_array( $table, array( $trp['dictionary'], $trp['gettext'] ), true ) || ! preg_match( '/_' . preg_quote( strtolower( $trp['lang'] ), '/' ) . '$/', $table ) ) {
			continue;
		}
		if ( $wpdb->get_var( 'SHOW COLUMNS FROM `' . esc_sql( $table ) . "` LIKE 'translated'" ) ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared
			$tables[ 'o' . ( ++$i ) . 'x' ] = array( $table, __( 'TranslatePress table', 'mcrb' ) . ' ' . $table );
		}
	}
	return $tables;
}

/**
 * Texts to fix: key => row.
 *
 * @param array $trp mcrb_glossary_trp().
 * @return array<string,array{type:string,table:string,id:int,field:string,original:string,old:string,new:string,where:string,ok:bool}>
 */
function mcrb_thai_fix_rows( $trp ) {
	global $wpdb;
	$rows = array();
	$add  = static function ( $key, $row ) use ( &$rows ) {
		// Posts and meta: only Thai text (the English FAQ says "Por Ror Bor").
		if ( 'table' !== $row['type'] && ! preg_match( '/[\x{0E00}-\x{0E7F}]/u', $row['old'] ) ) {
			return;
		}
		$row['new'] = mcrb_thai_fix_text( $row['old'], $row['original'] );
		if ( $row['new'] !== $row['old'] ) {
			// A text with broken placeholders is not saved (fix it in TranslatePress).
			$row['ok']    = mcrb_placeholders_match( '' !== $row['original'] ? $row['original'] : $row['old'], $row['new'] );
			$rows[ $key ] = $row;
		}
	};

	// 1. TranslatePress tables.
	foreach ( mcrb_thai_fix_tables( $trp ) as $prefix => $table ) {
		list( $where, $values ) = mcrb_thai_fix_like( 'translated' );
		$found = $wpdb->get_results( $wpdb->prepare( 'SELECT id, original, translated FROM `' . esc_sql( $table[0] ) . '` WHERE ' . $where, $values ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared
		foreach ( (array) $found as $row ) {
			$add(
				$prefix . $row->id,
				array(
					'type'     => 'table',
					'table'    => $table[0],
					'id'       => (int) $row->id,
					'field'    => 'translated',
					'original' => (string) $row->original,
					'old'      => (string) $row->translated,
					'where'    => $table[1],
				)
			);
		}
	}

	// 2. Thai written in posts (title, excerpt, text).
	foreach ( array(
		'post_title'   => 't',
		'post_excerpt' => 'e',
		'post_content' => 'c',
	) as $field => $letter ) {
		list( $where, $values ) = mcrb_thai_fix_like( $field );
		$found = $wpdb->get_results( $wpdb->prepare( "SELECT ID, {$field} AS value FROM {$wpdb->posts} WHERE post_status IN ('publish','draft','pending','private','future') AND post_type IN ('post','page') AND " . $where, $values ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		foreach ( (array) $found as $row ) {
			$add(
				'p' . $row->ID . $letter,
				array(
					'type'     => 'post',
					'table'    => $wpdb->posts,
					'id'       => (int) $row->ID,
					'field'    => $field,
					'original' => '',
					'old'      => (string) $row->value,
					/* translators: 1: post title, 2: field. */
					'where'    => sprintf( __( 'Post "%1$s" (%2$s)', 'mcrb' ), get_the_title( (int) $row->ID ), $field ),
				)
			);
		}
	}

	// 3. Thai written in post meta (Rank Math title / description…): plain
	// values only (a serialized value would break if its length changed).
	list( $where, $values ) = mcrb_thai_fix_like( 'meta_value' );
	$found = $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE meta_key NOT LIKE '\\_%' AND " . $where . ' LIMIT 500', $values ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared
	foreach ( (array) $found as $row ) {
		if ( is_serialized( $row->meta_value ) ) {
			continue;
		}
		$add(
			'm' . $row->meta_id,
			array(
				'type'     => 'meta',
				'table'    => $wpdb->postmeta,
				'id'       => (int) $row->meta_id,
				'field'    => (string) $row->meta_key,
				'original' => '',
				'old'      => (string) $row->meta_value,
				/* translators: 1: post title, 2: meta key. */
				'where'    => sprintf( __( 'Post "%1$s", meta %2$s', 'mcrb' ), get_the_title( (int) $row->post_id ), $row->meta_key ),
			)
		);
	}
	return $rows;
}

/**
 * Writes a text of a row (TranslatePress row, post field or meta).
 *
 * @param array  $item   Row or backup item.
 * @param string $text   Text.
 * @param int    $status TranslatePress status (tables only).
 */
function mcrb_thai_fix_write( $item, $text, $status ) {
	global $wpdb;
	if ( 'post' === ( $item['type'] ?? 'table' ) ) {
		wp_update_post(
			wp_slash(
				array(
					'ID'           => (int) $item['id'],
					$item['field'] => $text,
				)
			)
		);
	} elseif ( 'meta' === $item['type'] ) {
		$wpdb->update( $wpdb->postmeta, array( 'meta_value' => $text ), array( 'meta_id' => (int) $item['id'] ), array( '%s' ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.SlowDBQuery
		$post_id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_id = %d", (int) $item['id'] ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		wp_cache_delete( $post_id, 'post_meta' );
	} else {
		$wpdb->update( $item['table'], array( 'translated' => $text, 'status' => (int) $status ), array( 'id' => (int) $item['id'] ), array( '%s', '%d' ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}
}

/**
 * Handles "Apply selected", "Undo all fixes" and the search (called by
 * the Tools page).
 *
 * @return string[] Result lines.
 */
function mcrb_thai_fix_handle() {
	global $wpdb;
	if ( ! isset( $_POST['mcrb_thai_fix_apply'] ) && ! isset( $_POST['mcrb_thai_fix_undo'] ) ) {
		return array();
	}
	check_admin_referer( 'mcrb_thai_fix', 'mcrb_thai_fix_nonce' );
	$trp = mcrb_glossary_trp();
	if ( is_string( $trp ) ) {
		return array( $trp );
	}
	$backup = (array) get_option( MCRB_THAI_FIX_BACKUP, array() );
	if ( isset( $_POST['mcrb_thai_fix_undo'] ) ) {
		foreach ( $backup as $item ) {
			mcrb_thai_fix_write( $item, $item['old'], (int) ( $item['status'] ?? 0 ) );
		}
		delete_option( MCRB_THAI_FIX_BACKUP );
		if ( function_exists( 'wp_cache_flush_group' ) ) {
			wp_cache_flush_group( 'trp' );
		}
		/* translators: %d: rows. */
		return array( sprintf( __( '%d texts put back.', 'mcrb' ), count( $backup ) ) );
	}
	$rows     = mcrb_thai_fix_rows( $trp );
	$reviewed = method_exists( $trp['query'], 'get_constant_human_reviewed' ) ? (int) $trp['query']->get_constant_human_reviewed() : 2;
	$done     = 0;
	foreach ( array_map( 'sanitize_key', (array) wp_unslash( $_POST['mcrb_thai_fix'] ?? array() ) ) as $key ) {
		if ( ! isset( $rows[ $key ] ) || ! $rows[ $key ]['ok'] ) {
			continue;
		}
		$row = $rows[ $key ];
		if ( ! isset( $backup[ $key ] ) ) {
			$backup[ $key ] = array(
				'type'   => $row['type'],
				'table'  => $row['table'],
				'id'     => $row['id'],
				'field'  => $row['field'],
				'old'    => $row['old'],
				'status' => 'table' === $row['type'] ? (int) $wpdb->get_var( $wpdb->prepare( 'SELECT status FROM `' . esc_sql( $row['table'] ) . '` WHERE id = %d', $row['id'] ) ) : 0, // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			);
		}
		mcrb_thai_fix_write( $row, $row['new'], $reviewed );
		++$done;
	}
	update_option( MCRB_THAI_FIX_BACKUP, $backup, false );
	if ( function_exists( 'wp_cache_flush_group' ) ) {
		wp_cache_flush_group( 'trp' );
	}
	/* translators: %d: rows. */
	return array( $done ? sprintf( __( '%d texts fixed.', 'mcrb' ), $done ) : __( 'No row ticked: nothing was changed.', 'mcrb' ) );
}

/**
 * "Where is this Thai text?": every place a text is stored (all trp_
 * tables, posts, post meta), to see why a word on a page was not fixed.
 *
 * @param string $text Text to find.
 * @return array<int,array{where:string,id:string,text:string}>
 */
function mcrb_thai_find( $text ) {
	global $wpdb;
	$like  = '%' . $wpdb->esc_like( $text ) . '%';
	$found = array();
	foreach ( (array) $wpdb->get_col( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $wpdb->prefix . 'trp_' ) . '%' ) ) as $table ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$cols = (array) $wpdb->get_col( 'SHOW COLUMNS FROM `' . esc_sql( $table ) . '`' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared
		foreach ( array_intersect( array( 'translated', 'original' ), $cols ) as $col ) {
			foreach ( (array) $wpdb->get_results( $wpdb->prepare( 'SELECT id, `' . $col . '` AS value FROM `' . esc_sql( $table ) . '` WHERE `' . $col . '` LIKE %s LIMIT 20', $like ) ) as $row ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$found[] = array(
					'where' => $table . ' · ' . $col,
					'id'    => (string) $row->id,
					'text'  => (string) $row->value,
				);
			}
		}
	}
	foreach ( array( 'post_title', 'post_excerpt', 'post_content' ) as $field ) {
		foreach ( (array) $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_type, {$field} AS value FROM {$wpdb->posts} WHERE {$field} LIKE %s AND post_status <> 'trash' LIMIT 20", $like ) ) as $row ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$found[] = array(
				'where' => $wpdb->posts . ' · ' . $field . ' (' . $row->post_type . ')',
				'id'    => (string) $row->ID,
				'text'  => (string) $row->value,
			);
		}
	}
	foreach ( (array) $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE meta_value LIKE %s LIMIT 20", $like ) ) as $row ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$found[] = array(
			'where' => $wpdb->postmeta . ' · ' . $row->meta_key . ' (post ' . $row->post_id . ')',
			'id'    => (string) $row->meta_id,
			'text'  => (string) $row->meta_value,
		);
	}
	return $found;
}

/**
 * The "Thai fixes" section (Preview → Apply selected → Undo all).
 *
 * @param string[] $lines Result lines of the last action.
 */
function mcrb_thai_fix_section( $lines ) {
	$trp = mcrb_glossary_trp();
	if ( is_string( $trp ) ) {
		return;
	}
	$show   = $lines || isset( $_POST['mcrb_thai_fix_preview'] ); // phpcs:ignore WordPress.Security.NonceVerification -- read-only view switch.
	$find   = isset( $_POST['mcrb_thai_find'] ) ? sanitize_text_field( wp_unslash( $_POST['mcrb_thai_find'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- read-only search.
	$backup = (array) get_option( MCRB_THAI_FIX_BACKUP, array() );
	?>
	<h3 id="mcrb-thai-fix"><?php esc_html_e( 'Thai fixes (Google translation mistakes)', 'mcrb' ); ?></h3>
	<p><?php esc_html_e( 'MCRB 0.6.8: each fix applies in the context of its English (e.g. จักรยาน → มอเตอร์ไซค์ only when the English says bike / motorbike / scooter, กองเรือ → รถของเรา / รถทั้งหมด when it says fleet, ชั้นเรียน → คลาสเรียน for a lesson or ประเภท for a bike class). Fixed rows become human reviewed in TranslatePress, so Google does not overwrite them. Patterns and MRB status: docs/mrb-thai-fixes.md.', 'mcrb' ); ?></p>
	<p><?php esc_html_e( 'Lists every Thai text with จักรยาน not followed by ยนต์ (รถจักรยานยนต์ is right), สกูตเตอร์, ฝากเงิน / เงินฝาก (the rental deposit is มัดจำ), หนังสือเดินทาง (พาสปอร์ต), "Por Ror Bor" (พ.ร.บ.), บทเรียนการขี่ม้า / การขี่ม้า (horse riding → คลาสเรียนขับ / การขับขี่), รับสินค้า (→ รับรถ), ต่ออายุสมาชิกรายเดือน (→ ต่อเวลาเช่าเป็นรายเดือน), กองเรือ / ฝูงบิน (fleet → รถของเรา / รถทั้งหมด), ชั้นเรียน (class → คลาสเรียน / ประเภท), and a space between a Thai character and มอเตอร์ไซค์ ("มือสอง มอเตอร์ไซค์" → "มือสองมอเตอร์ไซค์"), wherever it is stored: all TranslatePress Thai tables (pages, blog posts with their titles and excerpts, menus, theme strings), posts and post meta. Ticked rows are saved. New machine translations already get the right words.', 'mcrb' ); ?></p>
	<?php if ( $lines ) : ?>
		<div class="notice notice-info inline">
			<?php foreach ( $lines as $mcrb_line ) : ?>
				<p><?php echo esc_html( $mcrb_line ); ?></p>
			<?php endforeach; ?>
			<p><strong><?php esc_html_e( 'Purge Breeze + Varnish + Object Cache now.', 'mcrb' ); ?></strong></p>
		</div>
	<?php endif; ?>
	<form method="post" action="#mcrb-thai-fix">
		<?php wp_nonce_field( 'mcrb_thai_fix', 'mcrb_thai_fix_nonce' ); ?>
		<?php if ( ! $show ) : ?>
			<?php submit_button( __( 'Preview Thai fixes', 'mcrb' ), 'secondary', 'mcrb_thai_fix_preview', false ); ?>
		<?php else : ?>
			<?php $rows = mcrb_thai_fix_rows( $trp ); ?>
			<?php if ( ! $rows ) : ?>
				<p><?php esc_html_e( 'Nothing to fix.', 'mcrb' ); ?></p>
			<?php else : ?>
				<p>
					<?php
					/* translators: %d: rows. */
					echo esc_html( sprintf( __( '%d texts to fix.', 'mcrb' ), count( $rows ) ) );
					?>
					<label><input type="checkbox" onclick="document.querySelectorAll('input[name=&quot;mcrb_thai_fix[]&quot;]').forEach(function(c){c.checked=this.checked;}.bind(this))"> <?php esc_html_e( 'Tick all', 'mcrb' ); ?></label>
				</p>
				<table class="widefat striped">
					<thead>
						<tr>
							<td class="check-column"></td>
							<th><?php esc_html_e( 'English', 'mcrb' ); ?></th>
							<th><?php esc_html_e( 'Thai now', 'mcrb' ); ?></th>
							<th><?php esc_html_e( 'Fixed Thai', 'mcrb' ); ?></th>
							<th><?php esc_html_e( 'Where', 'mcrb' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $rows as $mcrb_key => $mcrb_row ) : ?>
							<tr>
								<th scope="row" class="check-column">
									<?php if ( $mcrb_row['ok'] ) : ?>
										<input type="checkbox" name="mcrb_thai_fix[]" value="<?php echo esc_attr( $mcrb_key ); ?>">
									<?php endif; ?>
								</th>
								<td><?php echo esc_html( wp_trim_words( $mcrb_row['original'], 30 ) ); ?></td>
								<td lang="th"><?php echo esc_html( mb_substr( wp_strip_all_tags( $mcrb_row['old'] ), 0, 400 ) ); ?></td>
								<td lang="th"><?php echo esc_html( mb_substr( wp_strip_all_tags( $mcrb_row['new'] ), 0, 400 ) ); ?></td>
								<td><?php echo esc_html( $mcrb_row['where'] ); ?><?php echo $mcrb_row['ok'] ? '' : '<br><strong>' . esc_html__( 'Placeholders (%s…) differ from the English: not saved. Fix it in TranslatePress.', 'mcrb' ) . '</strong>'; ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<p><?php submit_button( __( 'Apply selected', 'mcrb' ), 'primary', 'mcrb_thai_fix_apply', false ); ?></p>
			<?php endif; ?>
		<?php endif; ?>
		<?php if ( $backup ) : ?>
			<p>
				<?php
				/* translators: %d: rows. */
				submit_button( sprintf( __( 'Undo all fixes (%d)', 'mcrb' ), count( $backup ) ), 'secondary', 'mcrb_thai_fix_undo', false );
				?>
			</p>
		<?php endif; ?>
	</form>

	<h4><?php esc_html_e( 'Where is this Thai text?', 'mcrb' ); ?></h4>
	<p class="description"><?php esc_html_e( 'Paste a few words you see on a Thai page (e.g. เมื่อเลือกเช่าจักรยาน): lists every place they are stored (TranslatePress tables, posts, post meta). Nothing is changed.', 'mcrb' ); ?></p>
	<form method="post" action="#mcrb-thai-fix">
		<input type="text" name="mcrb_thai_find" value="<?php echo esc_attr( $find ); ?>" class="regular-text" lang="th">
		<?php submit_button( __( 'Find', 'mcrb' ), 'secondary', 'mcrb_thai_find_run', false ); ?>
	</form>
	<?php if ( '' !== $find ) : ?>
		<?php $mcrb_found = mcrb_thai_find( $find ); ?>
		<?php if ( ! $mcrb_found ) : ?>
			<p><?php esc_html_e( 'Not stored anywhere: the page shows it from a cache (purge Breeze, Varnish and the object cache), or it is made on the fly.', 'mcrb' ); ?></p>
		<?php else : ?>
			<table class="widefat striped">
				<thead><tr><th><?php esc_html_e( 'Where', 'mcrb' ); ?></th><th>ID</th><th><?php esc_html_e( 'Text', 'mcrb' ); ?></th></tr></thead>
				<tbody>
					<?php foreach ( $mcrb_found as $mcrb_item ) : ?>
						<tr>
							<td><code><?php echo esc_html( $mcrb_item['where'] ); ?></code></td>
							<td><?php echo esc_html( $mcrb_item['id'] ); ?></td>
							<td lang="th"><?php echo esc_html( mb_substr( wp_strip_all_tags( $mcrb_item['text'] ), 0, 300 ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	<?php endif; ?>
	<?php
}
