<?php
$pageTitle = 'Our Team | Finwert';
require __DIR__ . '/includes/header.php';
?>
<style>
    /* Keep Megha immediately after the partner cards; remaining leadership cards follow. */
    .finwert-team-grid > .col-xl-4:nth-child(n+4):not(:last-child) { order: 1; }
</style>

<main class="finwert-team-page">
    <section class="finwert-page-hero">
        <div class="container finwert-page-hero-layout">
            <h1>Our Team</h1>
            <nav class="finwert-page-breadcrumb" aria-label="Breadcrumb">
                <a href="index.php">Home</a><span aria-hidden="true">/</span><span aria-current="page">Our Team</span>
            </nav>
            <?php include __DIR__ . '/includes/page-hero-slogan.php'; ?>
        </div>
    </section>

    <section class="vkl-gray-white-bg fix pt-100 pb-70">
        <div class="container">
            <div class="finwert-team-intro text-center">
                <p class="sub-title">Empowering Business &amp; Finance</p>
                <h2>Meet our Team</h2>
                <p class="intro-copy">Our experienced finance professionals combine technical expertise with practical business insight to help founders and growing companies move forward with confidence.</p>
            </div>

            <div class="row finwert-team-grid">
                <div class="col-xl-4 col-md-6 mb-30">
                    <article class="finwert-team-card">
                        <button type="button" class="finwert-team-card-image" aria-label="View Ronak N. Dharnidharka's profile" aria-haspopup="dialog" aria-controls="teamProfileDialog">
                            <img src="assets/img/myimage/Ronak N. Dharnidharka.png" alt="Ronak N. Dharnidharka">
                        </button>
                        <div class="finwert-team-card-content" hidden>
                            <h2>Ronak N. Dharnidharka</h2>
                            <p class="role">Partner</p>
                            <p><a href="https://www.linkedin.com/in/ronak-dharnidharka-60839310b/?utm_source=share&amp;utm_campaign=share_via&amp;utm_content=profile&amp;utm_medium=android_app" target="_blank" rel="noopener" aria-label="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.65-1.85 3.4-1.85 3.65 0 4.33 2.41 4.33 5.57v6.16l.01.01zM5.34 7.43c-1.14 0-2.06-.93-2.06-2.06S4.21 3.31 5.34 3.31s2.06.92 2.06 2.06-1.07 2.06-2.06 2.06zm1.78 13.02H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0z" />
                                    </svg></a></p>
                            <p>Mr. Ronak N. Dharnidharka is a tech-savvy Chartered Accountant with more than 15 years of experience across accounts, audit, budgeting, MIS, taxation, compliances, and payroll execution.</p>
                            <p>He specializes in end-to-end virtual CFO support for startups, helping leadership teams assess financial risks and make informed business decisions.</p>
                        </div>
                    </article>
                </div>

                <div class="col-xl-4 col-md-6 mb-30">
                    <article class="finwert-team-card">
                        <button type="button" class="finwert-team-card-image" aria-label="View Pratik M. Choudhary's profile" aria-haspopup="dialog" aria-controls="teamProfileDialog">
                            <img src="assets/img/myimage/Pratik M. Choudhary.png" alt="Pratik M. Choudhary">
                        </button>
                        <div class="finwert-team-card-content" hidden>
                            <h2>Pratik M. Choudhary</h2>
                            <p class="role">Partner</p>
                            <p><a href="https://www.linkedin.com/in/pratik-choudhary-ba3b1743/?skipRedirect=true&contentTrackingId=xVhjTXftRtWo%2FA%2BnqJdKZg%3D%3D&viewName=premium-nav-upsell-text&upsellOrderOrigin=Tracking%3Av1%3Apremium_nav_upsell_text%3ANav%3AIn-Product&lipi=urn%3Ali%3Apage%3Ad_flagship3_profile_view_base%3BaYO2zsFwRUu%2B29QJNT62jA%3D%3D" aria-label="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.65-1.85 3.4-1.85 3.65 0 4.33 2.41 4.33 5.57v6.16l.01.01zM5.34 7.43c-1.14 0-2.06-.93-2.06-2.06S4.21 3.31 5.34 3.31s2.06.92 2.06 2.06-1.07 2.06-2.06 2.06zm1.78 13.02H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0z" />
                                    </svg></a></p>
                            <p>Mr. Pratik M. Choudhary is a fellow member of The Institute of Chartered Accountants of India. He works with startups and closely held companies, with specialised experience in the Information Technology and Service industry.</p>
                            <p>His expertise spans accounts, audit, budgeting, MIS, taxation, compliances, payroll execution, licensing agreements, and legal documentation.</p>
                        </div>
                    </article>
                </div>

                <div class="col-xl-4 col-md-6 mb-30">
                    <article class="finwert-team-card">
                        <button type="button" class="finwert-team-card-image" aria-label="View Vikesh Agrawal's profile" aria-haspopup="dialog" aria-controls="teamProfileDialog">
                            <img src="assets/img/myimage/Vikesh Agrawal.png" alt="Vikesh Agrawal">
                        </button>
                        <div class="finwert-team-card-content" hidden>
                            <h2>Vikesh Agrawal</h2>
                            <p class="role">Partner</p>
                            <p><a href="https://www.linkedin.com/in/vikesh-agrawal-a5b62785?utm_source=share_via&amp;utm_content=profile&amp;utm_medium=member_android" target="_blank" rel="noopener" aria-label="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.65-1.85 3.4-1.85 3.65 0 4.33 2.41 4.33 5.57v6.16l.01.01zM5.34 7.43c-1.14 0-2.06-.93-2.06-2.06S4.21 3.31 5.34 3.31s2.06.92 2.06 2.06-1.07 2.06-2.06 2.06zm1.78 13.02H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0z" />
                                    </svg></a></p>
                            <p>Vikesh partners with founders and startups as a Virtual CFO, guiding them through financial planning, fundraising, investor relations, and compliance from incorporation through IPO readiness.</p>
                            <p>With more than 10 years of experience across startups, manufacturing, retail, and infrastructure, he provides end-to-end financial oversight across listed and unlisted companies.</p>
                        </div>
                    </article>
                </div>

                <!-- Leadership Team -->
                <div class="col-xl-4 col-md-6 mb-30">
                    <article class="finwert-team-card">
                        <button type="button" class="finwert-team-card-image" aria-label="View Tarun Kumar Rawat's profile" aria-haspopup="dialog" aria-controls="teamProfileDialog">
                            <img src="assets/img/myimage/Tarun Kumar Rawat.png" alt="Tarun Kumar Rawat">
                        </button>
                        <div class="finwert-team-card-content" hidden>
                            <h2>Tarun Kumar Rawat</h2>
                            <p class="role">Head, Central GST / Indirect Taxation</p>
                            <p class="location">Bengaluru</p>
                            <p><a href="https://www.linkedin.com/in/tarun-kumar-rawat-9060aa165/" target="_blank" rel="noopener" aria-label="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.65-1.85 3.4-1.85 3.65 0 4.33 2.41 4.33 5.57v6.16l.01.01zM5.34 7.43c-1.14 0-2.06-.93-2.06-2.06S4.21 3.31 5.34 3.31s2.06.92 2.06 2.06-1.07 2.06-2.06 2.06zm1.78 13.02H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0z" />
                                    </svg></a></p>
                            <p>A Chartered Accountant with over 7 years of specialized experience in GST compliance, litigation and indirect tax advisory, Tarun leads Finwert's central GST function. He has guided clients through complex departmental audits and search-and-seizure proceedings, and has drafted responses to 100+ GST notices — including litigation involving demands exceeding ₹400 crore. His work spans return filing, refunds, due diligence and GST impact analysis, backed by deep command of the GSTN portal, SAP and Tally ecosystems.</p>
                        </div>
                    </article>
                </div>

                <div class="col-xl-4 col-md-6 mb-30">
                    <article class="finwert-team-card">
                        <button type="button" class="finwert-team-card-image" aria-label="View CA Rohit Jangid's profile" aria-haspopup="dialog" aria-controls="teamProfileDialog">
                            <img src="assets/img/myimage/CA Rohit Jangid.png" alt="CA Rohit Jangid">
                        </button>
                        <div class="finwert-team-card-content" hidden>
                            <h2>CA Rohit Jangid</h2>
                            <p class="role">Lead, Finance & CFO Advisory</p>
                            <p class="location">Bengaluru</p>
                            <p><a href="https://www.linkedin.com/in/ca-rohitjangid-b3ab1317b" target="_blank" rel="noopener" aria-label="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.65-1.85 3.4-1.85 3.65 0 4.33 2.41 4.33 5.57v6.16l.01.01zM5.34 7.43c-1.14 0-2.06-.93-2.06-2.06S4.21 3.31 5.34 3.31s2.06.92 2.06 2.06-1.07 2.06-2.06 2.06zm1.78 13.02H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0z" />
                                    </svg></a></p>
                            <p>A Chartered Accountant with strong cross-functional expertise, Rohit leads Finwert's startup vertical, working closely with clients across D2C, fintech and SaaS. His experience spans CFO advisory, cross-border acquisitions and fundraises of up to $16 million, alongside investor relations, internal controls, and HR & payroll management for teams exceeding 600 people. He's equally comfortable setting up a company's first finance process as he is negotiating a shareholder agreement.</p>
                        </div>
                    </article>
                </div>

                <div class="col-xl-4 col-md-6 mb-30">
                    <article class="finwert-team-card">
                        <button type="button" class="finwert-team-card-image" aria-label="View Rohit Runthalla's profile" aria-haspopup="dialog" aria-controls="teamProfileDialog">
                            <img src="assets/img/myimage/Rohit Runthalla.png" alt="Rohit Runthalla">
                        </button>
                        <div class="finwert-team-card-content" hidden>
                            <h2>Rohit Runthalla</h2>
                            <p class="role">Lead, Startup Finance, MIS & Investor Reporting</p>
                            <p class="location">Mumbai</p>
                            <p><a href="https://www.linkedin.com/in/rohitrunthala-349ab6a8" target="_blank" rel="noopener" aria-label="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.65-1.85 3.4-1.85 3.65 0 4.33 2.41 4.33 5.57v6.16l.01.01zM5.34 7.43c-1.14 0-2.06-.93-2.06-2.06S4.21 3.31 5.34 3.31s2.06.92 2.06 2.06-1.07 2.06-2.06 2.06zm1.78 13.02H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0z" />
                                    </svg></a></p>
                            <p>Rohit leads end-to-end corporate finance engagements from Mumbai, with a particular focus on building the financial narratives that matter most to investors and management. His work bridges day-to-day accounts and finance operations with the reporting rigor growing companies need as they scale and engage with stakeholders.</p>
                        </div>
                    </article>
                </div>

                <div class="col-xl-4 col-md-6 mb-30">
                    <article class="finwert-team-card">
                        <button type="button" class="finwert-team-card-image" aria-label="View Kapil Pandey's profile" aria-haspopup="dialog" aria-controls="teamProfileDialog">
                            <img src="assets/img/myimage/Kapil Pandey.png" alt="Kapil Pandey">
                        </button>
                        <div class="finwert-team-card-content" hidden>
                            <h2>Kapil Pandey</h2>
                            <p class="role">Lead, Startup Finance, MIS & Investor Reporting</p>
                            <p class="location">Mumbai</p>
                            <p><a href="https://www.linkedin.com/in/kapilpandey-122148160" target="_blank" rel="noopener" aria-label="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.65-1.85 3.4-1.85 3.65 0 4.33 2.41 4.33 5.57v6.16l.01.01zM5.34 7.43c-1.14 0-2.06-.93-2.06-2.06S4.21 3.31 5.34 3.31s2.06.92 2.06 2.06-1.07 2.06-2.06 2.06zm1.78 13.02H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0z" />
                                    </svg></a></p>
                            <p>Kapil leads client delivery at Finwert, ensuring every engagement — however many are running at once — is completed on time and without compromise on accuracy. With deep expertise in GST, income taxation and MIS reporting, he brings structure and consistency to complex, fast-moving client accounts out of Mumbai.</p>
                        </div>
                    </article>
                </div>

                <div class="col-xl-4 col-md-6 mb-30">
                    <article class="finwert-team-card">
                        <button type="button" class="finwert-team-card-image" aria-label="View Shri Ram (Shriram Mundra)'s profile" aria-haspopup="dialog" aria-controls="teamProfileDialog">
                            <img src="assets/img/myimage/Shri Ram (Shriram Mundra).png" alt="Shri Ram (Shriram Mundra)">
                        </button>
                        <div class="finwert-team-card-content" hidden>
                            <h2>Shri Ram (Shriram Mundra)</h2>
                            <p class="role">Lead, Accounts & MIS</p>
                            <p class="location">Bengaluru</p>
                            <p><a href="https://www.linkedin.com/in/shrirammundra" target="_blank" rel="noopener" aria-label="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.65-1.85 3.4-1.85 3.65 0 4.33 2.41 4.33 5.57v6.16l.01.01zM5.34 7.43c-1.14 0-2.06-.93-2.06-2.06S4.21 3.31 5.34 3.31s2.06.92 2.06 2.06-1.07 2.06-2.06 2.06zm1.78 13.02H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0z" />
                                    </svg></a></p>
                            <p>A Chartered Accountant leading Accounts/ Revenue lead and MIS practice from Bengaluru for many clients, Shri Ram pairs strong financial analysis with the ability to lead teams effectively. His experience spans statutory compliance and finance operations for SaaS and startup clients, where accurate, timely reporting makes all the difference to founders and management alike.</p>
                        </div>
                    </article>
                </div>

                <div class="col-xl-4 col-md-6 mb-30">
                    <article class="finwert-team-card">
                        <button type="button" class="finwert-team-card-image" aria-label="View Yashesh H. Gosher's profile" aria-haspopup="dialog" aria-controls="teamProfileDialog">
                            <img src="assets/img/myimage/Yashesh H. Gosher.png" alt="Yashesh H. Gosher">
                        </button>
                        <div class="finwert-team-card-content" hidden>
                            <h2>Yashesh H. Gosher</h2>
                            <p class="role">Controllership Lead</p>
                            <p class="location">Bengaluru</p>
                            <p><a href="https://www.linkedin.com/in/yasheshgosher-9568a110b" target="_blank" rel="noopener" aria-label="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.65-1.85 3.4-1.85 3.65 0 4.33 2.41 4.33 5.57v6.16l.01.01zM5.34 7.43c-1.14 0-2.06-.93-2.06-2.06S4.21 3.31 5.34 3.31s2.06.92 2.06 2.06-1.07 2.06-2.06 2.06zm1.78 13.02H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0z" />
                                    </svg></a></p>
                            <p>With over 15 years of experience, including close to a decade at S.R. Batliboi & Associates (EY), Yashesh brings Big Four rigor to startup finance. As Finance Controller, he leads end-to-end accounts, compliance and reporting for a fast-growing healthcare business, with a strong focus on process automation that reduces manual effort without compromising accuracy.</p>
                        </div>
                    </article>
                </div>

                <div class="col-xl-4 col-md-6 mb-30">
                    <article class="finwert-team-card">
                        <button type="button" class="finwert-team-card-image" aria-label="View Nitesh Karwa's profile" aria-haspopup="dialog" aria-controls="teamProfileDialog">
                            <img src="assets/img/myimage/Nitesh Karwa.png" alt="Nitesh Karwa">
                        </button>
                        <div class="finwert-team-card-content" hidden>
                            <h2>Nitesh Karwa</h2>
                            <p class="role">Head, Company Secretarial & ROC Compliance</p>
                            <p class="location">Mumbai</p>
                            <p><a href="https://www.linkedin.com/in/niteshkarwa-0751a781" target="_blank" rel="noopener" aria-label="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.65-1.85 3.4-1.85 3.65 0 4.33 2.41 4.33 5.57v6.16l.01.01zM5.34 7.43c-1.14 0-2.06-.93-2.06-2.06S4.21 3.31 5.34 3.31s2.06.92 2.06 2.06-1.07 2.06-2.06 2.06zm1.78 13.02H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0z" />
                                    </svg></a></p>
                            <p>With close to 11 years of experience as a company secretary and legal manager, Nitesh leads Finwert's central CS and ROC function. He has built a strong reputation for lasting relationships with founders, guiding them through governance and regulatory requirements with clarity and consistency.</p>
                        </div>
                    </article>
                </div>

                <div class="col-xl-4 col-md-6 mb-30">
                    <article class="finwert-team-card">
                        <button type="button" class="finwert-team-card-image" aria-label="View Hemant Saini's profile" aria-haspopup="dialog" aria-controls="teamProfileDialog">
                            <img src="assets/img/myimage/Hemant Saini.png" alt="Hemant Saini">
                        </button>
                        <div class="finwert-team-card-content" hidden>
                            <h2>Hemant Saini</h2>
                            <p class="role">Multi-Location Project Lead</p>
                            <p class="location">Pan-India</p>
                            <p><a href="https://www.linkedin.com/in/ca-hemantsaini-88b02a169" target="_blank" rel="noopener" aria-label="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.65-1.85 3.4-1.85 3.65 0 4.33 2.41 4.33 5.57v6.16l.01.01zM5.34 7.43c-1.14 0-2.06-.93-2.06-2.06S4.21 3.31 5.34 3.31s2.06.92 2.06 2.06-1.07 2.06-2.06 2.06zm1.78 13.02H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0z" />
                                    </svg></a></p>
                            <p>A Chartered Accountant known for taking on projects across multiple locations at once, Hemant brings hands-on expertise in taxation, accounting and company law compliance. His ability to independently manage diverse engagements has made him one of Finwert's most versatile team members.</p>
                        </div>
                    </article>
                </div>

                <div class="col-xl-4 col-md-6 mb-30">
                    <article class="finwert-team-card">
                        <button type="button" class="finwert-team-card-image" aria-label="View Ripen Gala's profile" aria-haspopup="dialog" aria-controls="teamProfileDialog">
                            <img src="assets/img/myimage/Ripen Gala.png" alt="Ripen Gala">
                        </button>
                        <div class="finwert-team-card-content" hidden>
                            <h2>Ripen Gala</h2>
                            <p class="role">Lead, Finance & CFO Advisory</p>
                            <p class="location">Mumbai</p>
                            <p><a href="https://www.linkedin.com/in/ripengala-827a2b96" target="_blank" rel="noopener" aria-label="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.65-1.85 3.4-1.85 3.65 0 4.33 2.41 4.33 5.57v6.16l.01.01zM5.34 7.43c-1.14 0-2.06-.93-2.06-2.06S4.21 3.31 5.34 3.31s2.06.92 2.06 2.06-1.07 2.06-2.06 2.06zm1.78 13.02H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0z" />
                                    </svg></a></p>
                            <p>A Chartered Accountant with 7+ years of experience, Ripen works as a virtual CFO to startups and larger organisations navigating cross-border complexity. He has been part of fundraising rounds, sat through Big Four due diligence, and built financial models from scratch ahead of board meetings. What sets him apart is his focus on finance automation — using Python and other tools to cut manual effort out of month-end closes and MIS reporting.</p>
                        </div>
                    </article>
                </div>

                <div class="col-xl-4 col-md-6 mb-30">
                    <article class="finwert-team-card">
                        <button type="button" class="finwert-team-card-image" aria-label="View Megha Agrawal's profile" aria-haspopup="dialog" aria-controls="teamProfileDialog">
                            <img src="assets/img/myimage/Megha Agrawal.png" alt="Megha Agrawal">
                        </button>
                        <div class="finwert-team-card-content" hidden>
                            <h2>Megha Agrawal</h2>
                            <p class="role">Lead, Taxation & Audit</p>
                            <p class="location">Mumbai</p>
                            <p><a href="https://www.linkedin.com/in/meghaagrawal-941232139" target="_blank" rel="noopener" aria-label="LinkedIn"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.65-1.85 3.4-1.85 3.65 0 4.33 2.41 4.33 5.57v6.16l.01.01zM5.34 7.43c-1.14 0-2.06-.93-2.06-2.06S4.21 3.31 5.34 3.31s2.06.92 2.06 2.06-1.07 2.06-2.06 2.06zm1.78 13.02H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0z" />
                                    </svg></a></p>
                            <p>With over 7 years of experience in audit, taxation and financial compliance, Megha leads Finwert's taxation and audit practice. She manages end-to-end client engagements — from ITR filings and assessments to GST and TDS compliance — while mentoring a growing team of articleship trainees, all with a compliance-first mindset clients can rely on.</p>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
    <dialog class="finwert-profile-dialog" id="teamProfileDialog" aria-labelledby="teamProfileName">
        <button class="finwert-profile-nav finwert-profile-prev" type="button" aria-label="View previous team member">&#8592;</button>
        <button class="finwert-profile-nav finwert-profile-next" type="button" aria-label="View next team member">&#8594;</button>
        <div class="finwert-profile-layout">
            <button class="finwert-profile-close" type="button" aria-label="Close profile" autofocus>&times;</button>
            <img class="finwert-profile-photo" alt="">
            <div class="finwert-profile-copy" aria-live="polite">
                <h2 id="teamProfileName"></h2>
                <strong class="finwert-profile-role"></strong>
                <p class="finwert-profile-location"></p>
                <p class="finwert-profile-motto"></p>
                <div class="finwert-profile-bio"></div>
                <p class="finwert-profile-linkedin"></p>
            </div>
        </div>
    </dialog>
</main>

<script>
    (() => {
        const dialog = document.getElementById('teamProfileDialog');
        const profileButtons = Array.from(document.querySelectorAll('.finwert-team-card-image'));
        let trigger;
        let previousOverflow;
        let activeProfileIndex = 0;
        let touchStartX = 0;
        const teamMottos = {
            'Ronak N. Dharnidharka': 'Turn financial complexity into confident decisions.',
            'Pratik M. Choudhary': 'Strong foundations create sustainable businesses.',
            'Vikesh Agrawal': 'Plan with purpose. Grow with confidence.',
            'Tarun Kumar Rawat': 'Clarity in compliance builds lasting trust.',
            'CA Rohit Jangid': 'Build the right process before scaling the outcome.',
            'Rohit Runthalla': 'Every number should tell a useful story.',
            'Kapil Pandey': 'Accuracy, consistency and delivery without compromise.',
            'Shri Ram (Shriram Mundra)': 'Reliable reporting leads to better decisions.',
            'Yashesh H. Gosher': 'Simplify the process. Strengthen the control.',
            'Nitesh Karwa': 'Good governance is the foundation of enduring growth.',
            'Hemant Saini': 'Own every challenge and deliver with discipline.',
            'Ripen Gala': 'Automate the routine to focus on what matters.',
            'Megha Agrawal': 'Compliance done right creates peace of mind.'
        };

        const showProfile = (index) => {
            activeProfileIndex = (index + profileButtons.length) % profileButtons.length;
            const button = profileButtons[activeProfileIndex];
            const content = button.closest('.finwert-team-card').querySelector('.finwert-team-card-content');
            const portrait = button.querySelector('img');
            dialog.querySelector('#teamProfileName').textContent = content.querySelector('h2').textContent;
            dialog.querySelector('.finwert-profile-role').textContent = content.querySelector('.role').textContent;
            dialog.querySelector('.finwert-profile-motto').textContent = teamMottos[content.querySelector('h2').textContent] || '';
            const locationEl = dialog.querySelector('.finwert-profile-location');
            const locationContent = content.querySelector('.location');
            locationEl.textContent = locationContent ? locationContent.textContent : '';
            const linkedinEl = dialog.querySelector('.finwert-profile-linkedin');
            const linkedinContent = content.querySelector('a[href*="linkedin.com"]');
            linkedinEl.replaceChildren();
            if (linkedinContent) linkedinEl.appendChild(linkedinContent.cloneNode(true));
            const photo = dialog.querySelector('.finwert-profile-photo');
            photo.src = portrait.src;
            photo.alt = portrait.alt;
            dialog.querySelector('.finwert-profile-bio').replaceChildren(
                ...Array.from(content.querySelectorAll('p:not(.role):not(.location):not(.finwert-profile-linkedin)'), (paragraph) => {
                    if (paragraph.querySelector('a[href*="linkedin.com"]')) return null;
                    return paragraph.cloneNode(true);
                }).filter(Boolean)
            );
        };

        profileButtons.forEach((button, index) => {
            const card = button.closest('.finwert-team-card');
            const content = card.querySelector('.finwert-team-card-content');
            const summary = document.createElement('div');
            const name = document.createElement('h3');
            const role = document.createElement('p');
            summary.className = 'finwert-team-card-summary';
            name.textContent = content.querySelector('h2').textContent;
            role.textContent = content.querySelector('.role').textContent;
            summary.append(name, role);
            card.appendChild(summary);

            button.addEventListener('click', () => {
                trigger = button;
                showProfile(index);
                previousOverflow = document.body.style.overflow;
                document.body.style.overflow = 'hidden';
                dialog.showModal();
            });
        });
        dialog.querySelector('.finwert-profile-prev').addEventListener('click', () => showProfile(activeProfileIndex - 1));
        dialog.querySelector('.finwert-profile-next').addEventListener('click', () => showProfile(activeProfileIndex + 1));
        dialog.querySelector('.finwert-profile-close').addEventListener('click', () => dialog.close());
        dialog.querySelector('.finwert-profile-layout').addEventListener('touchstart', (event) => {
            touchStartX = event.changedTouches[0].clientX;
        }, {
            passive: true
        });
        dialog.querySelector('.finwert-profile-layout').addEventListener('touchend', (event) => {
            const distance = event.changedTouches[0].clientX - touchStartX;
            if (Math.abs(distance) < 50) return;
            showProfile(activeProfileIndex + (distance < 0 ? 1 : -1));
        }, {
            passive: true
        });
        dialog.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') showProfile(activeProfileIndex - 1);
            if (event.key === 'ArrowRight') showProfile(activeProfileIndex + 1);
        });
        dialog.addEventListener('click', (event) => {
            const bounds = dialog.getBoundingClientRect();
            if (event.target === dialog && (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom)) dialog.close();
        });
        dialog.addEventListener('close', () => {
            document.body.style.overflow = previousOverflow;
            if (trigger) trigger.focus();
        });
    })();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
