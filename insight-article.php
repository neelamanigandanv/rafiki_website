<?php
$articles = [
	'buying-foreign-currency' => [
		'category' => 'Tips',
		'title' => '5 Smart Tips Before You Buy Foreign Currency',
		'image' => 'assets/images/blog-1.png',
		'image_alt' => 'Customer being assisted at a currency exchange counter',
		'read_time' => '4 min read',
		'lead' => 'A little preparation can make buying foreign currency easier. Use these practical checks to understand the transaction and feel confident before you exchange.',
		'sections' => [
			[
				'heading' => 'Check the latest exchange rate',
				'paragraphs' => ['Rates can change, so confirm the current rate with the bureau before you exchange. Ask how much currency you will receive for the amount you plan to spend.'],
			],
			[
				'heading' => 'Know the total amount',
				'paragraphs' => ['Ask whether any fees or service charges apply. Confirm the final amount before the transaction is completed.'],
			],
			[
				'heading' => 'Bring valid identification',
				'paragraphs' => ['Have the identification required for your transaction ready. If you are travelling, plan your exchange early rather than leaving it until the last minute.'],
			],
			[
				'heading' => 'Count and keep your receipt',
				'paragraphs' => ['Count the money at the counter, confirm the currencies and denominations, and keep your receipt for your records.'],
			],
		],
		'callout' => [
			'title' => 'Plan ahead',
			'text' => 'For a larger exchange, contact the team in advance to check availability and the documents you may need.',
		],
		'figure' => [
			'image' => 'assets/images/blog-2.png',
			'alt' => 'Rafiki Forex Bureau customer service',
			'caption' => 'Ask our team if you need help preparing for an exchange.',
		],
	],
	'selling-foreign-currency' => [
		'category' => 'Guide',
		'title' => 'How to Sell Foreign Currency Safely and Confidently',
		'image' => 'assets/images/blog-2.png',
		'image_alt' => 'Customer visiting a currency exchange bureau',
		'read_time' => '4 min read',
		'lead' => 'Selling foreign currency is straightforward when you know what to bring and what to check. Follow these steps to keep the transaction clear from start to finish.',
		'sections' => [
			[
				'heading' => 'Check the currencies and condition',
				'paragraphs' => ['Confirm that the bureau handles the currency you want to sell. Keep notes together and ask whether any condition requirements apply.'],
			],
			[
				'heading' => 'Confirm the rate and amount',
				'paragraphs' => ['Ask for the current buying rate and the total Tanzanian Shilling amount before agreeing to the exchange.'],
			],
			[
				'heading' => 'Bring identification',
				'paragraphs' => ['Bring valid identification and any other documents required for your transaction. Requirements can vary depending on the amount and service.'],
			],
			[
				'heading' => 'Verify the payment',
				'paragraphs' => ['Count the cash you receive at the counter and check your receipt before leaving. Keep the receipt in case you need to refer to the transaction later.'],
			],
		],
		'callout' => [
			'title' => 'Need a hand?',
			'text' => 'Rafiki staff can explain the rate, verify the total and guide you through the required steps.',
		],
		'figure' => [
			'image' => 'assets/images/blog-3.png',
			'alt' => 'Foreign currency being exchanged',
			'caption' => 'Review the amount and transaction details before you leave the counter.',
		],
	],
	'international-money-transfer' => [
		'category' => 'Money Transfer',
		'title' => 'What to Know Before Sending Money Abroad',
		'image' => 'assets/images/blog-3.png',
		'image_alt' => 'Hands exchanging a US dollar bill',
		'read_time' => '5 min read',
		'lead' => 'A successful international transfer starts with accurate recipient details and a clear understanding of the fees, exchange rate and expected delivery time.',
		'sections' => [
			[
				'heading' => 'Confirm the recipient details',
				'paragraphs' => ['Check the recipient name and payment details carefully against their official information. Even small spelling or number errors can delay a transfer.'],
			],
			[
				'heading' => 'Ask about fees and exchange rates',
				'paragraphs' => ['Before sending, confirm the transfer fee, the exchange rate and the amount the recipient is expected to receive. Ask about any additional charges at the receiving end.'],
			],
			[
				'heading' => 'Prepare the required documents',
				'paragraphs' => ['Bring valid identification and provide any information required for the transfer. Requirements depend on the service and transaction.'],
			],
			[
				'heading' => 'Keep your reference details',
				'paragraphs' => ['Review the receipt before leaving and keep the transaction reference safe. Share it only with the intended recipient when needed to collect the funds.'],
			],
		],
		'callout' => [
			'title' => 'Check before you send',
			'text' => 'If you are unsure which transfer details or documents are needed, ask the Rafiki team before starting the transaction.',
		],
		'figure' => [
			'image' => 'assets/images/blog-4.png',
			'alt' => 'International money transfer service',
			'caption' => 'Keep your transfer receipt and reference details for your records.',
		],
	],
];

$requestedArticle = isset($_GET['article']) ? $_GET['article'] : null;
$article = is_string($requestedArticle) && array_key_exists($requestedArticle, $articles)
	? $articles[$requestedArticle]
	: null;

if ($article === null) {
	http_response_code(404);
}

$escape = function ($value) {
	return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

include 'includes/header.php';
?>

<?php if ($article === null): ?>
	<section class="rfb_InsightDetailHero bg-fffbf5">
		<div class="container-fluid">
			<div class="row justify-content-center">
				<div class="col-12 col-lg-10 col-xl-8">
					<a class="rfb_InsightBack" href="<?= $url_path ?>resources.php"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i><span>Back to Resources</span></a>
					<h1 class="rfb_InsightHeroTitle">Article not found</h1>
					<p>This article may have moved. Browse our Insights for more practical guides.</p>
					<a class="btn rfb_Border_Custombtn" href="<?= $url_path ?>resources.php">View Insights</a>
				</div>
			</div>
		</div>
	</section>
<?php else: ?>
	<section class="rfb_InsightDetailHero bg-fffbf5">
		<div class="rfb_InsightHeroMedia">
			<img class="img-fluid w-100" src="<?= $escape($url_path . $article['image']) ?>" alt="<?= $escape($article['image_alt']) ?>">
		</div>
		<div class="container-fluid">
			<div class="row justify-content-center">
				<div class="col-12 col-lg-10 col-xl-8">
					<a class="rfb_InsightBack" href="<?= $url_path ?>resources.php"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i><span>Back to Resources</span></a>
					<span class="rfb_InsightTag"><?= $escape($article['category']) ?></span>
					<h1 class="rfb_InsightHeroTitle"><?= $escape($article['title']) ?></h1>
					<div class="rfb_InsightMeta">
						<span><i class="fa-regular fa-calendar" aria-hidden="true"></i>December 8, 2026</span>
						<span><i class="fa-regular fa-clock" aria-hidden="true"></i><?= $escape($article['read_time']) ?></span>
						<span><i class="fa-regular fa-building" aria-hidden="true"></i>Rafiki Forex Bureau</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="rfb_InsightArticle bg-fffbf5">
		<div class="container-fluid">
			<div class="row justify-content-center">
				<div class="col-12 col-lg-10 col-xl-8">
					<div class="rfb_InsightArticle__body">
						<p class="rfb_InsightLead"><?= $escape($article['lead']) ?></p>

						<?php foreach ($article['sections'] as $section): ?>
							<div class="rfb_InsightSection">
								<h2><?= $escape($section['heading']) ?></h2>
								<?php foreach ($section['paragraphs'] as $paragraph): ?>
									<p><?= $escape($paragraph) ?></p>
								<?php endforeach; ?>
							</div>
						<?php endforeach; ?>

						<div class="rfb_InsightCallout">
							<h3><?= $escape($article['callout']['title']) ?></h3>
							<p><?= $escape($article['callout']['text']) ?></p>
						</div>

						<figure class="rfb_InsightFigure">
							<img class="img-fluid w-100" src="<?= $escape($url_path . $article['figure']['image']) ?>" alt="<?= $escape($article['figure']['alt']) ?>">
							<figcaption><?= $escape($article['figure']['caption']) ?></figcaption>
						</figure>

						<div class="rfb_InsightCta">
							<div>
								<h3>Need help with a currency exchange?</h3>
								<p>Talk to Rafiki for transparent rates and friendly support.</p>
							</div>
							<a class="btn rfb_Border_Custombtn" href="<?= $url_path ?>contact.php">Contact Us</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="bg-fffbf5 rfb_InsightRelated">
	<div class="container-fluid">
		<div class="row align-items-end justify-content-between g-3">
			<div class="col-12 col-lg-7">
				<span class="rfb_Highlighter">More from Rafiki</span>
				<h2 class="rfb_Customtitle mb-0">Related <span class="rfb_Bluetext">articles</span></h2>
			</div>
			<div class="col-12 col-lg-auto">
				<a class="rfb_InsightAllLink" href="<?= $url_path ?>resources.php">View all resources <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
			</div>
		</div>
		<div class="row g-4 mt-1">
			<div class="col-12 col-md-6 col-lg-4">
				<article class="rfb_InsightCard">
					<a class="rfb_InsightCard__media" href="<?= $url_path ?>insights/buying-foreign-currency">
						<img class="w-100" src="<?= $url_path ?>assets/images/service-buy.png" alt="Buying foreign currency">
					</a>
					<div class="rfb_InsightCard__body">
						<span class="rfb_InsightCard__tag">Tips</span>
						<h3><a href="<?= $url_path ?>insights/buying-foreign-currency">5 Smart Tips Before You Buy Foreign Currency</a></h3>
						<p>Simple steps to help you plan ahead and get the best value when buying USD, EUR, GBP and more.</p>
						<a class="rfb_InsightCard__link" href="<?= $url_path ?>insights/buying-foreign-currency">Read more <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
					</div>
				</article>
			</div>
			<div class="col-12 col-md-6 col-lg-4">
				<article class="rfb_InsightCard">
					<a class="rfb_InsightCard__media" href="<?= $url_path ?>insights/selling-foreign-currency">
						<img class="w-100" src="<?= $url_path ?>assets/images/blog-2.png" alt="Selling foreign currency">
					</a>
					<div class="rfb_InsightCard__body">
						<span class="rfb_InsightCard__tag">Guide</span>
						<h3><a href="<?= $url_path ?>insights/selling-foreign-currency">How to Sell Foreign Currency Safely and Confidently</a></h3>
						<p>What to bring, what to check, and how Rafiki makes selling your foreign currency quick and transparent.</p>
						<a class="rfb_InsightCard__link" href="<?= $url_path ?>insights/selling-foreign-currency">Read more <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
					</div>
				</article>
			</div>
			<div class="col-12 col-md-6 col-lg-4">
				<article class="rfb_InsightCard">
					<a class="rfb_InsightCard__media" href="<?= $url_path ?>insights/international-money-transfer">
						<img class="w-100" src="<?= $url_path ?>assets/images/blog-3.png" alt="Money transfer services">
					</a>
					<div class="rfb_InsightCard__body">
						<span class="rfb_InsightCard__tag">Money Transfer</span>
						<h3><a href="<?= $url_path ?>insights/international-money-transfer">What to Know Before Sending Money Abroad</a></h3>
						<p>A quick guide to safe, fast international transfers with the right documents and trusted support.</p>
						<a class="rfb_InsightCard__link" href="<?= $url_path ?>insights/international-money-transfer">Read more <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
					</div>
				</article>
			</div>
		</div>
	</div>
</section>

<?php include 'includes/footer.php'; ?>
