<?php
require_once __DIR__ . '/includes/functions.php';
if (!defined('PAGE_PATH')) define('PAGE_PATH', '/contact');
$pageSlug = 'contact';
// $loaderMsg tanımlanmıyor; header.php DB'den dile özel değeri okur

setPublicCache();

$ct = getSection('contact');
$breadcrumbs = [['Home', '/'], ['Contact', '/contact']];
require_once __DIR__ . '/includes/header.php';
?>

            <!-- hero area start -->
            <div class="tp-contact-us-ptb pt-200 p-relative">
               <div class="container container-1230">
                  <div class="tp-contact-us-wrap-ptb">
                     <div class="row justify-content-center">
                        <div class="col-xl-12">
                           <div class="tp-contact-us-heading tp_fade_anim" data-delay=".3">
                              <div class="tp-contact-us-title-box d-flex align-items-center mb-20">
                                 <span class="tp-section-subtitle pre tp_fade_anim"><?= e($ct['heroLabel'] ?? 'contact us') ?></span>
                                 <div class="">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="81" height="9" viewBox="0 0 81 9" fill="none">
                                       <rect y="4" width="80" height="1" fill="#000" />
                                       <path d="M77 7.96366L80.5 4.48183L77 1" stroke="#000" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                 </div>
                              </div>
                              <h3 class="tp-section-title pb-30"><?= $ct['heroTitle'] ?? "Let's Talk About <br>Your Next Project" ?>
                              </h3>
                           </div>
                        </div>
                     </div>
                     <div class="row">
                        <div class="col-lg-4"></div>
                        <div class="col-lg-8">
                           <div class="tp-contact-us-text tp_fade_anim">
                              <p class="m-0"><?= $ct['heroDesc'] ?? "Ready to bring your game to Turkish players? Get in touch with our team <br> to discuss your localization needs and discover how we can help" ?></p>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="tp-contact-us-bottom">
                  <div class="container">
                     <div class="row">
                        <div class="col-md-6">
                           <div class="tp-contact-us-text smooth">
                              <a class="px-line-lr" href="#down">
                                 <p>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="21" viewBox="0 0 15 21" fill="none">
                                    <rect x="6.25781" width="1.5" height="21" fill="currentColor" />
                                    <path d="M14.1641 13.6257C10.28 13.6257 7.13714 16.9239 7.13714 21" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" />
                                    <path d="M7.13672 21C7.13672 16.9239 3.99384 13.6257 0.109797 13.6257" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" />
                                    </svg> <?= e($ct['heroScrollText'] ?? 'Scroll to explore') ?>
                                 </p>
                              </a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- hero area end -->

            <!-- contact us form area start -->
            <div id="down" class="tp-contact-us-form-ptb pt-60 pb-120">
               <div class="container container-1750">
                  <div class="tp-contact-us-form-wrapper">
                     <div class="row justify-content-center">
                        <div class="col-lg-8">
                           <div class="tp-contact-us-wrap">
                              <h4 class="tp-contact-us-title mb-55"><?= e($ct['formTitle'] ?? 'Send a Message') ?></h4>
                              <form id="contact-form" action="assets/mail-contact-us.php" method="POST">
                                 <div class="row">
                                    <div class="col-lg-6">
                                       <div class="tp-contact-form-input mb-20">
                                          <label><?= e($ct['formNameLabel'] ?? 'Full name*') ?></label>
                                          <input name="name" type="text">
                                       </div>
                                    </div>
                                    <div class="col-lg-6">
                                       <div class="tp-contact-form-input mb-20">
                                          <label><?= e($ct['formEmailLabel'] ?? 'Email address*') ?></label>
                                          <input name="email" type="email">
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                       <div class="tp-contact-form-input mb-20">
                                          <label><?= e($ct['formCompanyLabel'] ?? 'Company / Studio') ?></label>
                                          <input name="company" type="text">
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                       <div class="tp-contact-form-input mb-20">
                                          <label><?= e($ct['formMsgLabel'] ?? 'Project Details / How Can We Help You*') ?></label>
                                          <textarea name="message" placeholder="<?= e($ct['formMsgPlaceholder'] ?? uiLabel('form_msg')) ?>"></textarea>
                                       </div>
                                       <div class="tp-contact-form-btn">
                                          <button class="w-100" type="submit"><span>
                                             <span class="text-1"><?= e($ct['formSubmitText'] ?? 'Send Message') ?></span>
                                             <span class="text-2"><?= e($ct['formSubmitText'] ?? 'Send Message') ?></span>
                                          </span>
                                          </button>
                                          <p class="ajax-response mt-5"></p>
                                       </div>
                                    </div>
                                 </div>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- contact us form area end -->

            <!-- about area start -->
            <div class="cn-contactform-support-area mb-140">
               <div class="container">
                  <div class="row justify-content-center">
                     <div class="col-xl-10">
                        <div class="cn-contactform-support-bg d-flex align-items-center justify-content-center" data-background="assets/img/contact/contact-us/contact-us-shape.png">
                           <div class="cn-contactform-support-text text-center">
                              <span><?= $ct['responseText'] ?? "Or contact us directly using the information below <br>We aim to respond within 24 hours" ?>
                              </span>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- about area end -->

         </main>

         <footer data-bg-color="#1C1D20">
<?php require_once __DIR__ . '/includes/footer.php'; ?>
