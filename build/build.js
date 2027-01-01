/* Builds the static jiser.ai site from the "jiser-ai" WordPress theme (jiser-ai-theme.zip).
   Usage: node build.js <theme dir> <dashicons.min.css> <out dir>
   Pages: / (home), /founders/, /insights/, /<article-slug>/ (as WordPress permalinks), /404.html.
   All links are relative, so the site works at a sub-path (GitHub Pages preview) and at https://jiser.ai/. */
'use strict';
const fs = require('fs'), path = require('path');
const [THEME, DASH, OUT] = process.argv.slice(2);
if (!THEME || !DASH || !OUT) { console.error('usage: node build.js <theme dir> <dashicons.min.css> <out dir>'); process.exit(1); }

const esc = s => String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
const SITE = 'Jiser.AI';
const O = {   // theme defaults (functions.php jiser_defaults)
  hero_tag: 'Now forming',
  hero_title: 'A community where the Middle East’s enterprise leaders work out AI together.',
  hero_text: 'Jiser.AI is bringing together C-level executives and business leaders in the Middle East to connect, discuss how to adopt AI in the enterprise, and create new AI concepts and innovations. We are now open to members.',
  location: 'Middle East community · Members from the UAE, KSA and across the region',
  founders: [
    { name: 'Karthikeyan Jayaraman', role: 'Co-founder', linkedin: 'https://www.linkedin.com/in/kcjayaraman/', photo: 'images/founder-1.jpg' },
    { name: 'Haya Abulfeilat', role: 'Co-founder', linkedin: 'https://www.linkedin.com/in/haya-abulfeilat-394771b2/', photo: 'images/founder-2.jpg' }
  ]
};
const ARTICLES = [   // functions.php jiser_launch_articles (newest first, as WordPress lists them)
  { slug: 'your-erp-your-ai-edge', title: 'Your ERP, Your AI Edge',
    excerpt: 'The iPhone moment for enterprise systems: a fungible AI layer above the ledger that holds your rules, exceptions and business DNA, then posts a clean transaction into the core.' },
  { slug: 'erp-organisational-dna', title: 'Build an ERP That Carries What Makes You Different',
    excerpt: 'Industry process knowledge is now abundant. The real value in an ERP programme has moved to two things: fungible architecture on the delivery side, and your own organisational DNA on the business side.' }
];
/* Join requests: a form service that emails each request (and keeps a list).
   Formspree: JOIN_ENDPOINT = 'https://formspree.io/f/<form id>'.  Empty = form shows a "not open yet" note. */
const JOIN_ENDPOINT = 'https://formspree.io/f/maejkzne';
const DESC = 'A member-led community where enterprise leaders and C-level executives connect and discuss how to adopt AI in the enterprise. Now forming.';

/* ------------------------------------------------------------------ layout (header.php, footer.php) */
function layout(depth, { title, description, body, bodyClass }) {
  const r = depth ? '../'.repeat(depth) : './', home = r;
  const menu = [['#about', 'About'], ['#who', 'Who It\'s For'], ['#agenda', 'Agenda'], ['#innovation', 'Innovation'], ['#how', 'What to Expect'], ['#insights', 'Insights']]
    .map(([h, l]) => `<li><a href="${home}${h}">${esc(l)}</a></li>`).join('')
    + `<li><a href="${r}founders/">Founders</a></li>`;
  return `<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>${esc(title)}</title>
<meta name="description" content="${esc(description || DESC)}">
<meta property="og:title" content="${esc(title)}">
<meta property="og:description" content="${esc(description || DESC)}">
<meta property="og:type" content="website">
<link rel="icon" href="${r}images/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Poppins:wght@500;600;700&family=Noto+Kufi+Arabic:wght@600;700&display=swap">
<link rel="stylesheet" href="${r}assets/dashicons.min.css">
<link rel="stylesheet" href="${r}assets/style.css">
<link rel="stylesheet" href="${r}assets/site.css">
</head>
<body class="${bodyClass || ''}">
<a class="screen-reader-text" href="#content">Skip to content</a>

<div class="top-bar">
	<div class="container">
		<span><span class="dashicons dashicons-groups" aria-hidden="true"></span>Now forming: a community for enterprise AI leaders.</span>
		<span><span class="dashicons dashicons-location" aria-hidden="true"></span>${esc(O.location)}</span>
	</div>
</div>

<header class="site-header">
	<div class="container">
		<div class="site-branding"><div><p class="site-title"><a href="${home}" rel="home" aria-label="Jiser.AI, جسر (bridge)"><span class="logo-en">${SITE}</span><span class="logo-ar" lang="ar" dir="rtl">جسر</span></a></p></div></div>
		<div class="header-actions">
			<a class="btn header-cta" href="${home}#join">Request to Join</a>
			<button class="menu-toggle dots" aria-controls="site-navigation" aria-expanded="false" aria-label="Menu" title="Menu"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><circle cx="12" cy="5" r="2.2"/><circle cx="12" cy="12" r="2.2"/><circle cx="12" cy="19" r="2.2"/></svg></button>
		</div>
		<nav id="site-navigation" class="main-navigation" aria-label="Primary"><ul id="primary-menu" class="menu">${menu}</ul></nav>
	</div>
</header>

<div id="content">
${body}
</div><!-- #content -->

<footer class="site-footer">
	<div class="footer-widgets">
		<div class="container">
			<div class="row">
				<div class="col">
					<h3 class="footer-logo" aria-label="Jiser.AI, جسر (bridge)"><span class="logo-en">${SITE}</span><span class="logo-ar" lang="ar" dir="rtl">جسر</span></h3>
					<p>${esc(DESC)}</p>
				</div>
				<div class="col">
					<h3>Quick Links</h3>
					<ul>
						<li><a href="${home}#who">Who it's for</a></li>
						<li><a href="${home}#how">What to expect</a></li>
						<li><a href="${r}founders/">Founders</a></li>
						<li><a href="${r}insights/">Insights</a></li>
						<li><a href="${home}#join">Request to join</a></li>
						<li><a href="${r}privacy/">Privacy Policy</a></li>
					</ul>
				</div>
				<div class="col">
					<h3>Get in Touch</h3>
					<ul>
						<li><span class="dashicons dashicons-location" aria-hidden="true"></span>${esc(O.location)}</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<div class="site-info">
		<div class="container">
			<span>&copy; ${new Date().getFullYear()} ${SITE}. All rights reserved.</span>
			<span>Member-led. &middot; <a href="${r}privacy/">Privacy Policy</a></span>
		</div>
	</div>
</footer>

<script src="${r}assets/navigation.js"></script>
</body>
</html>
`;
}
const sectionTitle = (sub, title, text) => `<div class="section-title"><span class="sub">${esc(sub)}</span><h2>${esc(title)}</h2>${text ? `<p>${esc(text)}</p>` : ''}</div>`;
const iconBox = (icon, h, p, num) => `<div class="icon-box"><span class="icon">${num ? `<span class="num">${num}</span>` : `<span class="dashicons ${icon}" aria-hidden="true"></span>`}</span><h3>${esc(h)}</h3><p>${esc(p)}</p></div>`;
const cta = (r, text) => `<section class="cta-band">
	<div class="container">
		<div>
			<h2>Membership is now open.</h2>
			<p>${esc(text)}</p>
		</div>
		<a class="btn btn-light" href="${r}#join">Request to Join</a>
	</div>
</section>`;
const postCard = (r, a) => `<div class="col col-3">
	<article class="post-card">
		<div class="thumb cover" aria-hidden="true"><span>Jiser.AI Insights</span></div>
		<div class="body">
			<h3><a class="card-link" href="${r}${a.slug}/">${esc(a.title)}</a></h3>
			<p>${esc(a.excerpt)}</p>
			<span class="read-more">Read the Article &rarr;</span>
		</div>
	</article>
</div>`;

/* ------------------------------------------------------------------ home (front-page.php) */
function home() {
  const r = './';
  const strip = [['dashicons-heart', 'Member-led', 'Run by its members, for its members.'], ['dashicons-groups', 'Peer-led', 'Leaders learning from leaders.'], ['dashicons-lightbulb', 'Innovation-driven', 'New AI concepts and designs.'], ['dashicons-building', 'Enterprise-focused', 'Built around real business needs.']];
  const who = [['dashicons-businessperson', 'CEOs and Board Members', 'Setting the AI ambition, the investment case and the risk appetite.'], ['dashicons-admin-network', 'CIOs, CTOs and CDOs', 'Deciding architecture, data readiness and build, buy or partner.'], ['dashicons-lightbulb', 'Chief AI Officers', 'Standing up the AI office, governance and delivery model.'], ['dashicons-chart-bar', 'COOs and CFOs', 'Redesigning operations and finance around AI, and funding it.'], ['dashicons-welcome-learn-more', 'CHROs', 'Preparing the workforce, skills and culture for AI.'], ['dashicons-building', 'Business Unit Heads', 'Owning the processes where AI has to earn its place.']];
  const agenda = [['Where do we start?', 'Finding and ranking use cases by value, feasibility and risk.'], ['AI and the core', 'Layering AI over ERP, CRM and operations systems without breaking them.'], ['Governance and trust', 'Policy, regulation, data sovereignty and responsible use in the region.'], ['Operating model', 'The AI office, talent, upskilling and who owns what.'], ['Proving value', 'Measuring return, funding scale-up and stopping what does not work.'], ['Agents at work', 'Where autonomous agents are ready for enterprise processes, and where they are not.']];
  const innovation = [['dashicons-lightbulb', 'New AI Concepts', 'Fresh ideas for how AI can change the way enterprises run.'], ['dashicons-admin-tools', 'New AI Features', 'Feature ideas formulated from the real needs that members raise.'], ['dashicons-layout', 'Designs and Blueprints', 'Designs that show how a concept would work inside an enterprise.'], ['dashicons-chart-line', 'Enterprise Innovations', 'New things for enterprises, taken from idea towards practice.']];
  const how = [['dashicons-format-chat', 'Leadership Roundtables', 'Closed-door sessions for a small group of peers. One real problem, an honest discussion.'], ['dashicons-networking', 'Industry Circles', 'Standing groups by sector, so the examples fit your business.'], ['dashicons-book-alt', 'Shared Playbooks', 'Frameworks, board papers and lessons learned, contributed by members.'], ['dashicons-editor-help', 'Ask the Community', 'A place to put a question to peers who have already faced it.']];
  const cols = (list, cls, fn) => list.map((x, i) => `<div class="col ${cls}">${fn(x, i)}</div>`).join('\n');
  const body = `<section class="hero">
	<div class="container">
		<span class="hero-tag">${esc(O.hero_tag)}</span>
		<h1>${esc(O.hero_title)}</h1>
		<p>${esc(O.hero_text)}</p>
		<a class="btn" href="#join">Request to Join</a>
		<a class="btn btn-outline" href="#how">What to Expect</a>
	</div>
</section>

<div class="feature-strip">
	<div class="container">
		<div class="row">
${strip.map(s => `			<div class="col"><span class="dashicons ${s[0]}" aria-hidden="true"></span><h3>${esc(s[1])}</h3><p>${esc(s[2])}</p></div>`).join('\n')}
		</div>
	</div>
</div>

<section id="about" class="section about">
	<div class="container">
		<div class="row">
			<div class="col col-2">
				<div class="about-image" role="img" aria-label="Leaders meeting on a bridge" style="background-image:url(images/about.svg)"></div>
			</div>
			<div class="col col-2">
				<span class="sub">Why We Are Forming It</span>
				<h2>Jiser means bridge.</h2>
				<p>Every leadership team is being asked what it is doing about AI, and most are working it out alone. Jiser.AI is being formed to bridge that gap: a place where the leaders who carry both the boardroom ambition and the adoption on the ground can connect and compare notes.</p>
				<ul class="check-list">
					<li>Honest peer conversations about what works and what does not</li>
					<li>For senior leaders inside enterprises</li>
					<li>A regional network across industries in the Middle East</li>
					<li>Shaped by its members from the start</li>
				</ul>
				<a class="btn" href="#join">Request to Join</a>
			</div>
		</div>
	</div>
</section>

<section id="who" class="section section-grey">
	<div class="container">
		${sectionTitle('Who It\'s For', 'For the People Accountable for the Outcome', 'For the leaders who decide where AI goes in the enterprise, and answer for the results.')}
		<div class="row gap">
${cols(who, 'col-3', w => iconBox(w[0], w[1], w[2]))}
		</div>
	</div>
</section>

<section id="agenda" class="section section-dark">
	<div class="container">
		${sectionTitle('The Agenda', 'The Questions We Will Work Through Together')}
		<div class="row gap">
${cols(agenda, 'col-3', (a, i) => iconBox('', a[0], a[1], String(i + 1).padStart(2, '0')))}
		</div>
	</div>
</section>

<section id="innovation" class="section section-grey">
	<div class="container">
		${sectionTitle('More Than a Community', 'Creating What Comes Next in Enterprise AI', 'Apart from the community, Jiser.AI will formulate new AI features and create new AI concepts, designs and innovations for enterprises.')}
		<div class="row gap">
${cols(innovation, 'col-4', n => iconBox(n[0], n[1], n[2]))}
		</div>
	</div>
</section>

<section id="how" class="section">
	<div class="container">
		${sectionTitle('What to Expect', 'What We Are Planning', 'The format will be shaped with our first members. This is where we intend to start.')}
		<div class="row gap">
${cols(how, 'col-4', h => iconBox(h[0], h[1], h[2]))}
		</div>
	</div>
</section>

<section id="insights" class="section section-grey">
	<div class="container">
		${sectionTitle('Insights', 'Thinking from the Founders', 'Our point of view on ERP, enterprise AI and building systems that carry what makes a business different.')}
		<div class="row gap cards">
${ARTICLES.map(a => postCard(r, a)).join('\n')}
		</div>
	</div>
</section>

${cta(r, 'Early members help shape the agenda, the format and the house rules.')}

<section id="join" class="section section-grey join">
	<div class="container">
		${sectionTitle('Request to Join', 'Take a Seat at the Table', 'Membership is by request. The community is run by its members, for its members.')}
		<div class="row">
			<div class="col col-2">
				<ol class="steps">
					<li><h3>Request to join</h3><p>Tell us your role and the AI question on your desk.</p></li>
					<li><h3>We review</h3><p>A short check that you lead inside an enterprise.</p></li>
					<li><h3>You hear from us first</h3><p>Members are welcomed as the community opens.</p></li>
				</ol>
			</div>
			<div class="col col-2">
				<div class="form-box">
					<h3>Membership Request</h3>
										<form id="join-form">
						<label>Full name<input type="text" name="name" autocomplete="name" required maxlength="120"></label>
						<label>Work email<input type="email" name="email" autocomplete="email" required maxlength="160"></label>
						<label>Company<input type="text" name="company" autocomplete="organization" required maxlength="160"></label>
						<label>Role
							<select name="role" required>
								<option value="" disabled selected>Select your role</option>
								<option>CEO or board member</option>
								<option>CIO, CTO or CDO</option>
								<option>Chief AI Officer</option>
								<option>COO, CFO or CHRO</option>
								<option>Business unit head</option>
								<option>Other senior leader</option>
							</select>
						</label>
						<label>Your biggest AI question right now<textarea name="question" rows="3" maxlength="2000"></textarea></label>
						<input type="text" name="_gotcha" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px">
						<button type="submit">Request to Join</button>
						<p class="form-note" id="join-status" role="status" aria-live="polite"></p>
					</form>
					<p class="form-note">We use your details only to review your request. We never share them. See our <a href="privacy/">Privacy Policy</a>.</p>
				</div>
			</div>
		</div>
	</div>
</section>
<script>
(function(){
  var f=document.getElementById('join-form'),st=document.getElementById('join-status'),b=f.querySelector('button');
  var EP=${JSON.stringify(JOIN_ENDPOINT)};
  f.addEventListener('submit',function(e){
    e.preventDefault();
    if(f._gotcha.value)return;
    if(!EP){st.innerHTML='Online requests open shortly. Meanwhile, please reach the founders on LinkedIn from the <a href="founders/">Founders</a> page.';return;}
    var d={};new FormData(f).forEach(function(v,k){if(k!=='_gotcha')d[k]=String(v).trim();});
    d._subject='Jiser.AI membership request: '+d.name+(d.company?' ('+d.company+')':'');
    b.disabled=true;st.textContent='Sending your request...';
    fetch(EP,{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify(d)})
      .then(function(r){return r.json().then(function(j){if(!r.ok||j.ok===false)throw new Error(r.status);});})
      .then(function(){f.reset();st.textContent='Thank you. Your request has been sent, and we will be in touch.';})
      .catch(function(){st.textContent='Sorry, your request could not be sent. Please try again in a moment.';})
      .then(function(){b.disabled=false;});
  });
})();
</script>`;
  return layout(0, { title: SITE + ' – A community for enterprise AI leaders', body, bodyClass: 'home' });
}

/* ------------------------------------------------------------------ founders (page-founders.php) */
function founders() {
  const r = '../';
  const bring = [['dashicons-awards', 'Proven Innovation', 'We are proven innovators, and we bring that experience to every conversation.'], ['dashicons-lightbulb', 'New Technology and AI Concepts', 'We will bring new technology and new AI concepts to the community.'], ['dashicons-admin-tools', 'Real Business Problems', 'Everything we bring is aimed at solving problems enterprises actually have.'], ['dashicons-heart', 'Giving Back', 'This community is our contribution to society, run for its members.']];
  const body = `<div class="page-header"><div class="container"><h1>Founders</h1></div></div>

<section class="section">
	<div class="container">
		${sectionTitle('A Note from the Founders', 'Why We Started Jiser.AI')}
		<div class="letter">
			<p>We are proven innovators. We have worked with leading consulting companies, serving energy, consumer, logistics and industrial clients, on multi-million, innovation award-winning projects in the region. We are starting Jiser.AI to put that experience to work for others: we will bring new technology and new AI concepts to the table, with one purpose, to solve real business problems alongside the leaders who face them.</p>
			<p>As founders, we are happy to start this community. It is our way of contributing to society: a place where enterprise leaders can connect, learn from one another and shape what comes next in AI together.</p>
			<p>We look forward to welcoming you.</p>
			<p class="signature">${esc(O.founders[0].name)} &amp; ${esc(O.founders[1].name)}<br><span>Co-founders, Jiser.AI</span></p>
		</div>
	</div>
</section>

<section class="section section-grey">
	<div class="container">
		${sectionTitle('What We Bring', 'Our Commitment to the Community')}
		<div class="row gap">
${bring.map(b => `			<div class="col col-4">${iconBox(b[0], b[1], b[2])}</div>`).join('\n')}
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		${sectionTitle('The Team', 'Meet the Co-founders')}
		<div class="row gap founders">
${O.founders.map(f => `			<div class="col col-2">
				<div class="founder-card">
					<img class="avatar" src="${r}${f.photo}" alt="${esc(f.name)}">
					<h3>${esc(f.name)}</h3>
					<span class="role">${esc(f.role)}</span>
					<a class="linkedin" href="${esc(f.linkedin)}" target="_blank" rel="noopener" aria-label="${esc(f.name)} on LinkedIn"><span class="dashicons dashicons-linkedin" aria-hidden="true"></span>LinkedIn</a>
				</div>
			</div>`).join('\n')}
		</div>
	</div>
</section>

${cta(r, 'Join us and help shape the community from the start.')}`;
  return layout(1, { title: 'Founders – ' + SITE, description: 'The co-founders of Jiser.AI and why they started a community for enterprise AI leaders.', body, bodyClass: 'page page-founders' });
}

/* ------------------------------------------------------------------ articles (singular.php) and the Insights list (index.php) */
function article(a) {
  const r = '../';
  const html = fs.readFileSync(path.join(THEME, 'articles', a.slug + '.html'), 'utf8').split('{{THEME_URI}}/').join(r);
  const body = `<div class="page-header"><div class="container"><h1>${esc(a.title)}</h1></div></div>
<div class="content-area">
	<div class="container">
		<div class="row">
			<main class="site-main">
				<article class="entry post">
					<div class="entry-content">
${html}
					</div>
				</article>
				<p><a class="read-more" href="${r}insights/">&larr; All insights</a></p>
			</main>
		</div>
	</div>
</div>`;
  return layout(1, { title: a.title + ' – ' + SITE, description: a.excerpt, body, bodyClass: 'single single-post' });
}
function insights() {
  const r = '../';
  const body = `<div class="page-header"><div class="container"><h1>Insights</h1></div></div>
<div class="content-area">
	<div class="container">
		<div class="row">
			<main class="site-main">
${ARTICLES.map(a => `				<article class="entry post">
					<h2 class="entry-title"><a href="${r}${a.slug}/">${esc(a.title)}</a></h2>
					<p>${esc(a.excerpt)}</p>
					<a class="read-more" href="${r}${a.slug}/">Read More &rarr;</a>
				</article>`).join('\n')}
			</main>
		</div>
	</div>
</div>`;
  return layout(1, { title: 'Insights – ' + SITE, description: 'Thinking from the founders of Jiser.AI on ERP and enterprise AI.', body, bodyClass: 'blog' });
}
/* ------------------------------------------------------------------ privacy policy */
const POLICY_DATE = '1 January 2027';
function privacy() {
  const r = '../';
  const body = `<div class="page-header"><div class="container"><h1>Privacy Policy</h1></div></div>
<div class="content-area">
	<div class="container">
		<div class="row">
			<main class="site-main">
				<article class="entry page">
					<div class="entry-content policy">
<p class="deck">How Jiser.AI collects, stores, uses and protects the details you share with us.</p>
<p class="byline">Last updated: ${POLICY_DATE}</p>

<p>Jiser.AI is a member-led community for enterprise AI leaders. It is based in the Middle East, with members from the UAE, the Kingdom of Saudi Arabia and across the region. We ask for as little personal data as we can, we use it only to run the community, and we never sell it.</p>

<h2>1. What we collect</h2>
<p><strong>When you request to join.</strong> The Request to Join form asks for:</p>
<ul>
	<li>your full name, work email, company and role;</li>
	<li>optionally, the AI question you are working on.</li>
</ul>
<p><strong>When you write to us.</strong> We keep the emails you send us and our replies.</p>
<p><strong>What we do not collect.</strong> This website sets no cookies and runs no analytics, advertising or tracking tools. We never ask for payment details, identity documents or other sensitive personal data.</p>
<p><strong>Technical data collected by our providers.</strong> When you open any page, your browser connects to two services:</p>
<ul>
	<li>our website hosting provider, which may record your IP address in its security logs;</li>
	<li>Google Fonts, which supplies the text fonts and also receives your IP address.</li>
</ul>
<p>We do not receive or use that data.</p>

<h2>2. How we use your details</h2>
<ul>
	<li>To review your request to join, which includes checking that you hold a leadership role in an enterprise.</li>
	<li>To contact you about your request, and, if you become a member, about community sessions, circles and activities.</li>
	<li>To shape the community agenda. We may group the questions members raise into themes; anything we share with others from this is anonymous.</li>
</ul>
<p>We do not sell, rent or trade your details. We do not give them to sponsors, advertisers or other third parties for their own use. We do not add you to marketing lists. We never share your details with other members without first asking you.</p>

<h2>3. Your consent</h2>
<p>Sending the Request to Join form or writing to us is your consent for us to use your details as this policy describes. You can withdraw your consent at any time. We will then delete your details, unless we have to keep something to meet a legal obligation.</p>

<h2>4. Where your details are stored</h2>
<ul>
	<li><strong>A form-processing service</strong> receives what you send through the form. It stores it in our account and forwards it to us by email.</li>
	<li><strong>Our email inbox</strong> holds join requests and our correspondence with you.</li>
	<li><strong>Working lists.</strong> If you become a member, we keep a members list with your name, company, role and email, so that we can invite you to community activities.</li>
</ul>
<p>Because these services may store data outside your country, your details can be transferred to, and processed in, other countries. We use only established providers that apply recognised security safeguards.</p>

<h2>5. Who can see your details</h2>
<p>Only the Jiser.AI founders can see your details. As the community grows, a small number of named organisers may be given access, and only to what they need for their role. Our service providers process the data only to run their service for us.</p>
<p>We would disclose personal data to an authority only if the law requires it.</p>

<h2>6. How we protect your details</h2>
<ul>
	<li>The whole website uses HTTPS, so the form is sent encrypted.</li>
	<li>We protect the accounts that hold your details with strong, unique passwords and two-step sign-in.</li>
	<li>We limit access to the people who need it, and we review that access regularly.</li>
	<li>We keep only the details we need, and we do not copy them into other tools without a reason.</li>
	<li>If a breach affects your details, we will tell you promptly and take steps to limit the harm.</li>
</ul>
<p>Please do not include confidential company information in the form. A general description of your AI question is enough.</p>

<h2>7. How long we keep your details</h2>
<ul>
	<li><strong>Join requests that do not lead to membership:</strong> deleted within 12 months of the request.</li>
	<li><strong>Members:</strong> kept while you are a member, then deleted within 90 days after you leave.</li>
	<li><strong>Emails with us:</strong> kept as long as they are needed for the purpose they were sent, and reviewed at least once a year.</li>
</ul>
<p>We delete your details sooner if you ask, unless the law requires us to keep them.</p>

<h2>8. Your rights</h2>
<p>You can ask us to:</p>
<ul>
	<li>tell you what personal data we hold about you and give you a copy;</li>
	<li>correct details that are wrong or out of date;</li>
	<li>delete your details, or stop using them for a particular purpose;</li>
	<li>stop contacting you.</li>
</ul>
<p>We answer requests within 30 days. We handle personal data in line with the principles of the UAE Personal Data Protection Law (Federal Decree-Law No. 45 of 2021), the Saudi Personal Data Protection Law and the other data protection laws of the countries our members come from.</p>

<h2>9. Age</h2>
<p>The community is for senior professionals. We do not knowingly collect details from anyone under 18.</p>

<h2>10. Changes to this policy</h2>
<p>We may update this policy as the community develops. We will change the date at the top when we do. If we change how we use your details in a significant way, we will tell our members.</p>

<h2>11. Contact us</h2>
<p>To ask a question or make a request about your data, reply to any email you have received from us, or send the <a href="${r}#join">Request to Join</a> form with "Privacy request" in the question field. We will reply from our own email address.</p>
					</div>
				</article>
			</main>
		</div>
	</div>
</div>`;
  return layout(1, { title: 'Privacy Policy – ' + SITE, description: 'How Jiser.AI collects, stores, uses and protects your contact details.', body, bodyClass: 'page page-privacy' });
}
function notFound() {
  /* served for any missing path, so links are absolute from the site root */
  const body = `<div class="page-header"><div class="container"><h1>Page Not Found</h1></div></div>
<div class="content-area"><div class="container" style="text-align:center"><p>The page you are looking for is not here.</p><a class="btn" href="/">Back to Home</a></div></div>`;
  return layout(0, { title: 'Page not found – ' + SITE, body, bodyClass: 'error404' }).split('href="./').join('href="/').split('src="./').join('src="/');
}

/* ------------------------------------------------------------------ write */
const put = (rel, s) => { const f = path.join(OUT, rel); fs.mkdirSync(path.dirname(f), { recursive: true }); fs.writeFileSync(f, s); };
const copy = (from, rel) => { const f = path.join(OUT, rel); fs.mkdirSync(path.dirname(f), { recursive: true }); fs.copyFileSync(from, f); };
fs.rmSync(OUT, { recursive: true, force: true });
put('index.html', home());
put('founders/index.html', founders());
put('insights/index.html', insights());
ARTICLES.forEach(a => put(a.slug + '/index.html', article(a)));
put('404.html', notFound());
put('privacy/index.html', privacy());
/* search engines */
const PAGES = [['', '1.0', 'weekly'], ['founders/', '0.8', 'monthly'], ['insights/', '0.7', 'weekly'], ...ARTICLES.map(a => [a.slug + '/', '0.7', 'monthly']), ['privacy/', '0.3', 'yearly']];
const today = new Date().toISOString().slice(0, 10);
put('sitemap.xml', `<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
${PAGES.map(([u, pr, f]) => `  <url><loc>https://jiser.ai/${u}</loc><lastmod>${today}</lastmod><changefreq>${f}</changefreq><priority>${pr}</priority></url>`).join('\n')}
</urlset>
`);
put('robots.txt', `User-agent: *
Allow: /

Sitemap: https://jiser.ai/sitemap.xml
`);
/* theme stylesheet without the WordPress theme header comment */
put('assets/style.css', fs.readFileSync(path.join(THEME, 'style.css'), 'utf8').replace(/^\/\*[\s\S]*?\*\/\s*/, '/* Jiser.AI - from the jiser-ai theme style.css */\n'));
/* Three-dots menu: the theme's menu toggle, opened on every screen size as a drop-down panel. */
put('assets/navigation.js', `(function () {
	var nav = document.getElementById('site-navigation'), button = document.querySelector('.menu-toggle');
	if (!nav || !button) return;
	function set(open) { nav.classList.toggle('toggled', open); button.setAttribute('aria-expanded', open ? 'true' : 'false'); }
	button.addEventListener('click', function (e) { e.stopPropagation(); set(!nav.classList.contains('toggled')); });
	nav.addEventListener('click', function (e) { if (e.target.tagName === 'A') set(false); });
	document.addEventListener('click', function (e) { if (!nav.contains(e.target)) set(false); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && nav.classList.contains('toggled')) { set(false); button.focus(); } });
}());
`);
put('assets/site.css', `/* Header: logo, menu links (desktop) or a three-dots menu button (smaller screens), Request to Join */
.site-header .container { flex-wrap: nowrap; position: relative; gap: 16px; }
.site-title a { display: inline-flex; flex-direction: column; align-items: center; }
.logo-ar { font-family: "Noto Kufi Arabic", Tahoma, sans-serif; font-size: 17px; font-weight: 700; line-height: 1; color: #0F766E; margin-top: 7px; letter-spacing: 0; }
.form-box select:invalid { color: #8a96a3; }
.form-box select option { color: #0B1F33; }
.footer-widgets h3.footer-logo { display: inline-flex; flex-direction: column; align-items: center; font-size: 22px; line-height: 1; padding-bottom: 14px; }
.footer-logo .logo-ar { color: #5EEAD4; font-size: 16px; margin-top: 8px; }
.header-actions { display: flex; align-items: center; gap: 10px; }
.header-cta { padding: 11px 24px; font-size: 13px; }
.menu-toggle.dots { display: inline-flex; align-items: center; justify-content: center; width: 46px; height: 46px; padding: 0; border-radius: 50%; background: transparent; border: 2px solid transparent; color: #0B1F33; }
.menu-toggle.dots svg { fill: currentColor; }
.menu-toggle.dots:hover, .menu-toggle.dots[aria-expanded="true"] { background: #EEF6F5; border-color: #EEF6F5; color: #0F766E; }
.menu-toggle.dots:focus-visible { outline: 2px solid #0F766E; outline-offset: 2px; }
.main-navigation, .main-navigation.toggled { position: absolute; top: calc(100% - 6px); right: 20px; flex: none; min-width: 250px; padding: 8px 0; background: #fff; border-top: 3px solid #0F766E; border-radius: 0 0 10px 10px; box-shadow: 0 14px 30px rgba(11,31,51,.16); z-index: 101; }
.main-navigation { display: none; }
.main-navigation.toggled { display: block; }
.main-navigation ul { display: block; }
.main-navigation a { padding: 11px 22px; border-top: 0; font-size: 13px; }
.main-navigation a:hover { background: #F5F9F9; }
/* Theme fix: the About and Join rows' -25px side margin was wider than the 20px page padding (sideways scroll below 1220px) */
.about .row, .join .row { margin-left: -20px; margin-right: -20px; }
/* Desktop: links shown in the header; the three dots are for smaller screens */
@media (min-width: 1181px) {
	.menu-toggle.dots { display: none; }
	.site-branding { order: 0; }
	.main-navigation, .main-navigation.toggled { display: block; position: static; order: 1; margin-left: auto; min-width: 0; padding: 0; background: none; border: 0; border-radius: 0; box-shadow: none; }
	.header-actions { order: 2; }
	.main-navigation ul { display: flex; }
	.main-navigation a { padding: 28px 11px; }
	.main-navigation a:hover { background: none; }
}
@media (max-width: 640px) {
	.site-header .container { min-height: 68px; }
	.site-title { font-size: 23px; }
	.logo-ar { font-size: 15px; }
	.header-cta { padding: 9px 16px; font-size: 12px; letter-spacing: .3px; }
	.main-navigation, .main-navigation.toggled { left: 12px; right: 12px; min-width: 0; }
}
`);
/* dashicons: keep only the embedded WOFF font (the .eot files are not bundled) */
put('assets/dashicons.min.css', fs.readFileSync(DASH, 'utf8').replace(/src:url\("\.\.\/fonts\/dashicons\.eot[^"]*"\);src:url\("\.\.\/fonts\/dashicons\.eot[^"]*"\) format\("embedded-opentype"\),/, 'src:'));
for (const f of fs.readdirSync(path.join(THEME, 'images'))) copy(path.join(THEME, 'images', f), 'images/' + f);
put('.nojekyll', '');
put('CNAME', 'jiser.ai\n');   /* custom domain for GitHub Pages */
put('images/favicon.svg', '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" rx="14" fill="#0B1F33"/><text x="32" y="45" font-family="Poppins,Arial,sans-serif" font-size="38" font-weight="700" text-anchor="middle" fill="#5EEAD4">J</text></svg>');
console.log('built', OUT);
