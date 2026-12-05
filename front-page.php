<?php
/**
 * Front page — a production-ready, customer-facing crypto-exchange landing page.
 *
 * The hero mounts the keyless CryptoPayr swap widget; the surrounding sections
 * explain how exchanging works and why it is safe, so a first-time visitor can
 * swap with confidence. All copy is editable from the Customizer.
 *
 * @package CryptoPayr_Exchange
 */

if (!defined('ABSPATH')) {
    exit;
}
get_header();

/* Inline icon helper (stroke icons, currentColor). */
if (!function_exists('cpxt_icon')) :
function cpxt_icon($name)
{
    $p = [
        'bolt'    => '<path d="M13 2 3 14h7l-1 8 10-12h-7l1-8z"/>',
        'shield'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'coins'   => '<circle cx="8" cy="8" r="6"/><path d="M18.09 10.37A6 6 0 1 1 10.34 18M7 6h1v4M16.71 13.88l.7.71-2.82 2.82"/>',
        'globe'   => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
        'lock'    => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'check'   => '<path d="M20 6 9 17l-5-5"/>',
        'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'wallet'  => '<path d="M3 7a2 2 0 0 1 2-2h13a2 2 0 0 1 2 2v3H3z"/><path d="M3 10v7a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-4"/><path d="M16 13h5v3h-5a1.5 1.5 0 0 1 0-3z"/>',
        'refresh' => '<path d="M3 12a9 9 0 0 1 15-6.7L21 8M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15 6.7L3 16M3 21v-5h5"/>',
        'pin'     => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'support' => '<path d="M4 15v-3a8 8 0 0 1 16 0v3"/><path d="M18 19a2 2 0 0 1-2 2h-3"/><rect x="2" y="14" width="4" height="6" rx="1.5"/><rect x="18" y="14" width="4" height="6" rx="1.5"/>',
        'eye'     => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>',
        'route'   => '<circle cx="6" cy="19" r="3"/><circle cx="18" cy="5" r="3"/><path d="M9 19h6a3 3 0 0 0 3-3V8M6 16V9a3 3 0 0 1 3-3h6"/>',
        'search'  => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
    ];
    $inner = $p[$name] ?? $p['check'];
    return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $inner . '</svg>';
}
endif;

$cpxt_from = strtoupper(cpxt_opt('default_from'));
$cpxt_to   = strtoupper(cpxt_opt('default_to'));
?>

<!-- Hero -->
<section class="cpx-hero" id="cpx-exchange">
    <div class="cpx-wrap cpx-hero-grid">
        <div class="cpx-hero-copy">
            <?php if (cpxt_opt('hero_eyebrow')) : ?>
                <span class="cpx-eyebrow"><?php echo cpxt_icon('bolt'); ?><?php echo esc_html(cpxt_opt('hero_eyebrow')); ?></span>
            <?php endif; ?>
            <h1>
                <?php echo esc_html(cpxt_opt('hero_title')); ?>
                <?php if (cpxt_opt('hero_hl')) : ?><span class="cpx-hl"><?php echo esc_html(cpxt_opt('hero_hl')); ?></span><?php endif; ?>
            </h1>
            <p class="cpx-hero-lede"><?php echo esc_html(cpxt_opt('hero_lede')); ?></p>
            <div class="cpx-hero-cta">
                <a class="cpx-btn cpx-btn-primary" href="#cpx-exchange"><?php esc_html_e('Start a swap', 'cryptopayr-exchange'); ?></a>
                <a class="cpx-btn cpx-btn-ghost" href="#cpx-how"><?php esc_html_e('How it works', 'cryptopayr-exchange'); ?></a>
            </div>
            <div class="cpx-hero-trust">
                <span><?php echo cpxt_icon('check'); ?><?php esc_html_e('No account needed', 'cryptopayr-exchange'); ?></span>
                <span><?php echo cpxt_icon('check'); ?><?php esc_html_e('Non-custodial', 'cryptopayr-exchange'); ?></span>
                <span><?php echo cpxt_icon('check'); ?><?php esc_html_e('Live market rates', 'cryptopayr-exchange'); ?></span>
            </div>
        </div>

        <div class="cpx-hero-media">
            <div class="cpx-widget-card">
                <?php echo cpxt_render_widget(); // escaped in the builder ?>
            </div>
        </div>
    </div>
</section>

<!-- Trust stat band -->
<section class="cpx-section cpx-section-alt cpx-stats-band">
    <div class="cpx-wrap cpx-stats">
        <div><div class="cpx-stat-num">900+</div><div class="cpx-stat-label"><?php esc_html_e('Coins & tokens', 'cryptopayr-exchange'); ?></div></div>
        <div><div class="cpx-stat-num">~5 min</div><div class="cpx-stat-label"><?php esc_html_e('Typical swap time', 'cryptopayr-exchange'); ?></div></div>
        <div><div class="cpx-stat-num">24/7</div><div class="cpx-stat-label"><?php esc_html_e('Always open', 'cryptopayr-exchange'); ?></div></div>
        <div><div class="cpx-stat-num">0</div><div class="cpx-stat-label"><?php esc_html_e('Accounts to create', 'cryptopayr-exchange'); ?></div></div>
    </div>
</section>

<!-- Why exchange here -->
<section class="cpx-section" id="cpx-why">
    <div class="cpx-wrap">
        <div class="cpx-section-head">
            <h2><?php esc_html_e('A faster, safer way to exchange crypto', 'cryptopayr-exchange'); ?></h2>
            <p><?php esc_html_e('Convert one coin into another in a few taps — no sign-up, no custody, no surprises.', 'cryptopayr-exchange'); ?></p>
        </div>
        <div class="cpx-grid-3">
            <?php
            $features = [
                ['bolt',   __('Instant & automatic', 'cryptopayr-exchange'), __('Send your deposit and the payout is dispatched automatically once the network confirms — most swaps settle in minutes.', 'cryptopayr-exchange')],
                ['lock',   __('Non-custodial by design', 'cryptopayr-exchange'), __('Your coins go straight from your wallet to the payout address. There is no account holding your funds and nothing to withdraw.', 'cryptopayr-exchange')],
                ['coins',  __('Best available rates', 'cryptopayr-exchange'), __('Live market pricing with a clear quote before you send. Choose a floating rate or lock a fixed rate so you know exactly what you get.', 'cryptopayr-exchange')],
                ['globe',  __('900+ coins & networks', 'cryptopayr-exchange'), __('Bitcoin, Ethereum, stablecoins and hundreds more across every major chain — all from one simple exchange.', 'cryptopayr-exchange')],
                ['shield', __('Private & KYC-free', 'cryptopayr-exchange'), __('No identity checks for swaps up to $10,000. Only the details needed to complete your exchange are ever collected.', 'cryptopayr-exchange')],
                ['route',  __('Every order tracked', 'cryptopayr-exchange'), __('Each swap has its own order page and id, so you can follow it from deposit to payout at any time.', 'cryptopayr-exchange')],
            ];
            foreach ($features as $f) : ?>
                <div class="cpx-card">
                    <div class="cpx-card-icon"><?php echo cpxt_icon($f[0]); ?></div>
                    <h3><?php echo esc_html($f[1]); ?></h3>
                    <p><?php echo esc_html($f[2]); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How it works -->
<section class="cpx-section cpx-section-alt" id="cpx-how">
    <div class="cpx-wrap">
        <div class="cpx-section-head">
            <h2><?php esc_html_e('How exchanging works', 'cryptopayr-exchange'); ?></h2>
            <p><?php esc_html_e('Four simple steps — no registration, no waiting on approvals.', 'cryptopayr-exchange'); ?></p>
        </div>
        <div class="cpx-steps">
            <div class="cpx-step"><h3><?php esc_html_e('Choose your pair', 'cryptopayr-exchange'); ?></h3><p><?php esc_html_e('Pick the coin you have and the coin you want, then enter an amount to see a live quote.', 'cryptopayr-exchange'); ?></p></div>
            <div class="cpx-step"><h3><?php esc_html_e('Add your wallet', 'cryptopayr-exchange'); ?></h3><p><?php esc_html_e('Paste the address where you want to receive your coins. This is where the exchange pays you out.', 'cryptopayr-exchange'); ?></p></div>
            <div class="cpx-step"><h3><?php esc_html_e('Send your deposit', 'cryptopayr-exchange'); ?></h3><p><?php esc_html_e('Send the exact amount to the address shown — scan the QR or copy it into your wallet.', 'cryptopayr-exchange'); ?></p></div>
            <div class="cpx-step"><h3><?php esc_html_e('Receive your coins', 'cryptopayr-exchange'); ?></h3><p><?php esc_html_e('Once the deposit confirms, your new coins are sent automatically. Track progress by order id.', 'cryptopayr-exchange'); ?></p></div>
        </div>
    </div>
</section>

<!-- Understanding your swap (education) -->
<section class="cpx-section" id="cpx-learn">
    <div class="cpx-wrap">
        <div class="cpx-section-head">
            <h2><?php esc_html_e('Understanding your swap', 'cryptopayr-exchange'); ?></h2>
            <p><?php esc_html_e('A few things worth knowing before your first exchange.', 'cryptopayr-exchange'); ?></p>
        </div>
        <div class="cpx-learn-grid">
            <div class="cpx-learn-card">
                <div class="cpx-card-icon"><?php echo cpxt_icon('refresh'); ?></div>
                <h3><?php esc_html_e('Floating vs fixed rate', 'cryptopayr-exchange'); ?></h3>
                <p><?php esc_html_e('A floating rate follows the market until your deposit is confirmed — usually the best price. A fixed rate locks your quote for a short window, so the amount you receive is guaranteed, for a small premium.', 'cryptopayr-exchange'); ?></p>
            </div>
            <div class="cpx-learn-card">
                <div class="cpx-card-icon"><?php echo cpxt_icon('clock'); ?></div>
                <h3><?php esc_html_e('Network confirmations', 'cryptopayr-exchange'); ?></h3>
                <p><?php esc_html_e('After you send, the blockchain needs a few confirmations before the swap can complete. Timing depends on the coin and network — some are near-instant, others take longer.', 'cryptopayr-exchange'); ?></p>
            </div>
            <div class="cpx-learn-card">
                <div class="cpx-card-icon"><?php echo cpxt_icon('wallet'); ?></div>
                <h3><?php esc_html_e('The right address & tag', 'cryptopayr-exchange'); ?></h3>
                <p><?php esc_html_e('Always paste a receiving address on the correct network, and include a memo or destination tag when your coin needs one. The exchange pays out exactly to what you provide.', 'cryptopayr-exchange'); ?></p>
            </div>
            <div class="cpx-learn-card">
                <div class="cpx-card-icon"><?php echo cpxt_icon('route'); ?></div>
                <h3><?php esc_html_e('Minimums & refunds', 'cryptopayr-exchange'); ?></h3>
                <p><?php esc_html_e('Each pair has a small minimum so it clears network fees. If a swap can’t complete, providing a return address means your deposit can be sent straight back to you.', 'cryptopayr-exchange'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Security & privacy -->
<section class="cpx-section cpx-section-alt">
    <div class="cpx-wrap cpx-split">
        <div class="cpx-split-copy">
            <span class="cpx-eyebrow"><?php echo cpxt_icon('shield'); ?><?php esc_html_e('Security first', 'cryptopayr-exchange'); ?></span>
            <h2><?php esc_html_e('Your keys, your coins', 'cryptopayr-exchange'); ?></h2>
            <p class="cpx-split-lede"><?php esc_html_e('This is a non-custodial exchange: funds are never parked in an account. Your deposit is converted and sent directly to the wallet you name, so you stay in control from start to finish.', 'cryptopayr-exchange'); ?></p>
            <ul class="cpx-checklist">
                <li><?php echo cpxt_icon('check'); ?><?php esc_html_e('No account, no password, nothing to hack.', 'cryptopayr-exchange'); ?></li>
                <li><?php echo cpxt_icon('check'); ?><?php esc_html_e('Only the details needed to complete a swap are collected.', 'cryptopayr-exchange'); ?></li>
                <li><?php echo cpxt_icon('check'); ?><?php esc_html_e('Every order is verifiable by its own id and status page.', 'cryptopayr-exchange'); ?></li>
                <li><?php echo cpxt_icon('check'); ?><?php esc_html_e('Deposits that can’t complete are returned to your address.', 'cryptopayr-exchange'); ?></li>
            </ul>
        </div>
        <div class="cpx-split-panel">
            <div class="cpx-assure">
                <div class="cpx-assure-row"><?php echo cpxt_icon('lock'); ?><div><strong><?php esc_html_e('Non-custodial', 'cryptopayr-exchange'); ?></strong><span><?php esc_html_e('Wallet-to-wallet, no holding account', 'cryptopayr-exchange'); ?></span></div></div>
                <div class="cpx-assure-row"><?php echo cpxt_icon('eye'); ?><div><strong><?php esc_html_e('Private', 'cryptopayr-exchange'); ?></strong><span><?php esc_html_e('No KYC on swaps up to $10,000', 'cryptopayr-exchange'); ?></span></div></div>
                <div class="cpx-assure-row"><?php echo cpxt_icon('support'); ?><div><strong><?php esc_html_e('Supported', 'cryptopayr-exchange'); ?></strong><span><?php esc_html_e('Help on every order, around the clock', 'cryptopayr-exchange'); ?></span></div></div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="cpx-section" id="cpx-faq">
    <div class="cpx-wrap">
        <div class="cpx-section-head">
            <h2><?php esc_html_e('Frequently asked questions', 'cryptopayr-exchange'); ?></h2>
            <p><?php esc_html_e('Everything you need to know before you exchange.', 'cryptopayr-exchange'); ?></p>
        </div>
        <div class="cpx-faq">
            <?php
            $faqs = [
                [__('Do I need an account to exchange?', 'cryptopayr-exchange'), __('No. Just pick two coins, enter your receiving address and send your deposit. There is no sign-up and no KYC for swaps up to $10,000.', 'cryptopayr-exchange')],
                [__('How long does a swap take?', 'cryptopayr-exchange'), __('Most exchanges finish within minutes. The exact time depends on how quickly your deposit is confirmed on its network and how busy that chain is.', 'cryptopayr-exchange')],
                [__('What’s the difference between a floating and fixed rate?', 'cryptopayr-exchange'), __('A floating rate settles at the market price when your deposit confirms — usually the best deal. A fixed rate locks your quote for a short window so the received amount is guaranteed, for a small premium.', 'cryptopayr-exchange')],
                [__('Which coins can I exchange?', 'cryptopayr-exchange'), __('Bitcoin, Ethereum, USDT, USDC, BNB, Solana, Litecoin and 900+ other coins and tokens across all major networks. Start typing a ticker in the exchange box to find yours.', 'cryptopayr-exchange')],
                [__('Are there fees?', 'cryptopayr-exchange'), __('The quote you see already includes the service fee, so the amount shown is what you receive. Standard blockchain network fees still apply to your deposit, as with any crypto transaction.', 'cryptopayr-exchange')],
                [__('Is it safe? Do you hold my coins?', 'cryptopayr-exchange'), __('The exchange is non-custodial — funds are never held in an account. Your deposit is converted and sent directly to the wallet address you provide.', 'cryptopayr-exchange')],
                [__('What if something goes wrong?', 'cryptopayr-exchange'), __('Every order has a status page and id you can check any time. If a swap can’t be completed, providing a return address lets your deposit be sent straight back to you.', 'cryptopayr-exchange')],
            ];
            foreach ($faqs as $q) : ?>
                <details>
                    <summary><?php echo esc_html($q[0]); ?></summary>
                    <p><?php echo esc_html($q[1]); ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cpx-section cpx-cta-band">
    <div class="cpx-wrap">
        <div class="cpx-cta-inner">
            <h2><?php esc_html_e('Ready to exchange?', 'cryptopayr-exchange'); ?></h2>
            <p><?php esc_html_e('Get a live quote in seconds and swap your crypto in minutes — no account, no hassle.', 'cryptopayr-exchange'); ?></p>
            <a class="cpx-btn cpx-btn-primary" href="#cpx-exchange"><?php esc_html_e('Start a swap', 'cryptopayr-exchange'); ?></a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
