<?php
$isSeptemberToDecember = (date('m') >= 9);
$grossIncomeModalLink = match (ICL_LANGUAGE_CODE) {
    'en' => '#modal-gross_income',
    'et' => '#modal-brutotulu',
    default => null,
};
?>
<div class="card calculator rounded-4">
    <div class="card-body p-2 third-pillar-calculator">
        <form>
            <?php if ($isSeptemberToDecember) { ?>
                <div class="card bg-gray-2 p-3 rounded-3">
                    <div class="mb-3 row align-items-center">
                        <label for="yearlyWage" class="col-sm-6 col-lg-5 col-xl-6 col-form-label pe-0">
                            <?php _e('Total gross income', TEXT_DOMAIN); ?> (<a
                                href="<?php echo esc_url($grossIncomeModalLink); ?>"><?php _e('view', TEXT_DOMAIN); ?></a>)
                        </label>
                        <div class="col-sm-6 col-lg-7 col-xl-6">
                            <div class="input-group input-group-lg">
                                <input type="text" data-1p-ignore class="form-control text-end" id="yearlyWage"
                                       value="24000" inputmode="decimal" autocomplete="off">
                                <span class="input-group-text"><?php _e('&euro;/year', TEXT_DOMAIN); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 row align-items-center">
                        <label for="wageDeduction" class="col-sm-6 col-lg-5 col-xl-6 col-form-label pe-0">
                            <?php _e('of which dividends', TEXT_DOMAIN); ?><span
                                class="inline-help d-inline-block"
                                role="button" tabindex="0" aria-label="<?php esc_attr_e('More information', TEXT_DOMAIN); ?>" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                title="<?php _e('Gross income, from which income tax has not been withheld as a private person. For example, dividends received from an Estonian company; dividends that have been taxed abroad.', TEXT_DOMAIN); ?>"
                            ></span>
                        </label>
                        <div class="col-sm-6 col-lg-7 col-xl-6">
                            <div class="input-group input-group-lg">
                                <input type="text" data-1p-ignore class="form-control text-end" id="wageDeduction"
                                       inputmode="decimal" placeholder="0" autocomplete="off">
                                <span class="input-group-text"><?php _e('&euro;/year', TEXT_DOMAIN); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="mb-0 row align-items-center">
                        <label for="taxReliefs" class="col-sm-6 col-lg-5 col-xl-6 col-form-label pe-0">
                            <?php _e('Other tax reliefs', TEXT_DOMAIN); ?><span
                                class="inline-help d-inline-block"
                                role="button" tabindex="0" aria-label="<?php esc_attr_e('More information', TEXT_DOMAIN); ?>" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                title="<?php _e('Gifts and donations, education costs, including kindergarten fees. Limited to 1200 euros in total, but no more than 50 percent of taxable income in Estonia.', TEXT_DOMAIN); ?>"
                            ></span>
                        </label>
                        <div class="col-sm-6 col-lg-7 col-xl-6">
                            <div class="input-group input-group-lg">
                                <input type="text" data-1p-ignore class="form-control text-end" id="taxReliefs" max="1200"
                                       placeholder="0" inputmode="decimal" autocomplete="off">
                                <span class="input-group-text"><?php _e('&euro;/year', TEXT_DOMAIN); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-2 p-3 py-4 text-navy">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="me-3">
                            <span
                                class="d-inline-block fs-6 lh-sm"><?php _e('Yearly gain from income tax', TEXT_DOMAIN); ?></span><span
                                class="inline-help d-inline-block"
                                role="button" tabindex="0" aria-label="<?php esc_attr_e('More information', TEXT_DOMAIN); ?>" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                title="<?php _e('The declaration of income for this year will start on February 15 next year. Remember that you cannot get more income tax back than you paid this year.', TEXT_DOMAIN); ?>"
                            ></span>
                        </div>
                        <div class="fs-5 lh-1 fw-bold text-green text-nowrap"><span id="savingsSum">792</span> €</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-4">
                        <div class="me-3">
                            <span
                                class="d-inline-block fs-5 lh-sm fw-medium"><?php _e('Contribute up to', TEXT_DOMAIN); ?></span><span
                                class="inline-help d-inline-block"
                                role="button" tabindex="0" aria-label="<?php esc_attr_e('More information', TEXT_DOMAIN); ?>" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                title="<?php _e('Contributions to the III pillar are subject to an income tax discount of up to 15% of taxable income in Estonia, but not more than 6000&nbsp;€/year', TEXT_DOMAIN); ?>"
                            ></span>
                        </div>
                        <div class="fs-2 lh-1 fw-bold text-nowrap"><span id="yearlyAmount">3600</span> €</div>
                    </div>
                </div>
                <!-- CTA -->
                <div class="d-grid px-3 pb-3">
                    <a href="<?php echo get_app_url("/3rd-pillar-payment") ?>" class="btn btn-primary btn-lg mt-2">
                        <?php _e('Make a III pillar payment', TEXT_DOMAIN); ?>
                    </a>
                </div>
            <?php } else { ?>
                <div class="card bg-gray-2 p-3 rounded-3">
                    <div class="mb-3 align-items-center row">
                        <label for="monthlyWage" class="col-sm-6 col-lg-5 col-xl-6 col-form-label pe-0">
                            <?php _e('Gross salary', TEXT_DOMAIN); ?><span
                                class="inline-help d-inline-block"
                                role="button" tabindex="0" aria-label="<?php esc_attr_e('More information', TEXT_DOMAIN); ?>" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                title="<?php _e('Your monthly gross salary (before tax). Including parental benefits, unemployment insurance benefits, sickness benefits, pension, etc.', TEXT_DOMAIN); ?>"
                            ></span>
                        </label>
                        <div class="col-sm-6 col-lg-7 col-xl-6">
                            <div class="input-group input-group-lg">
                                <input type="text" data-1p-ignore class="form-control text-end" id="monthlyWage"
                                       value="2000" inputmode="decimal" autocomplete="off">
                                <span class="input-group-text" style="min-width: 110px">
                                    <?php _e('&euro;/month', TEXT_DOMAIN); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="mb-0 align-items-center row">
                        <label for="wageAddition" class="col-sm-6 col-lg-5 col-xl-6 col-form-label pe-0">
                            <?php _e('Other gross income', TEXT_DOMAIN); ?><span
                                class="inline-help d-inline-block"
                                role="button" tabindex="0" aria-label="<?php esc_attr_e('More information', TEXT_DOMAIN); ?>" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                title="<?php _e('Yearly gross income taxed at 22% including rental, Airbnb, interest, income from the sale of securities or other assets; dividends taxed at 7%; and II/III pillar pension payments at 10% or 22%.', TEXT_DOMAIN); ?>"
                            ></span>
                        </label>
                        <div class="col-sm-6 col-lg-7 col-xl-6">
                            <div class="input-group input-group-lg">
                                <input type="text" data-1p-ignore class="form-control text-end" id="wageAddition"
                                       inputmode="decimal" placeholder="0" autocomplete="off">
                                <span class="input-group-text" style="min-width: 110px">
                                    <?php _e('&euro;/year', TEXT_DOMAIN); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-2 p-3 py-4 text-navy">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="me-3">
                            <span
                                class="d-inline-block fs-6 lh-sm"><?php _e('Yearly gain from income tax', TEXT_DOMAIN); ?></span><span
                                class="inline-help d-inline-block"
                                role="button" tabindex="0" aria-label="<?php esc_attr_e('More information', TEXT_DOMAIN); ?>" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                title="<?php _e('The declaration of income for this year will start on February 15 next year. Remember that you cannot get more income tax back than you paid this year.', TEXT_DOMAIN); ?>"
                            ></span>
                        </div>
                        <div class="fs-5 lh-1 fw-bold text-green text-nowrap"><span id="savingsSum">792</span> €</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-4">
                        <div class="me-3">
                            <span
                                class="d-inline-block fs-5 lh-sm fw-medium"><?php _e('Contribute monthly up to', TEXT_DOMAIN); ?></span><span
                                class="inline-help d-inline-block"
                                role="button" tabindex="0" aria-label="<?php esc_attr_e('More information', TEXT_DOMAIN); ?>" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                title="<?php _e('Contributions to the III pillar are subject to an income tax discount of up to 15% of taxable income in Estonia, but not more than 6000&nbsp;€/year', TEXT_DOMAIN); ?>"
                            ></span>
                        </div>
                        <div class="fs-2 lh-1 fw-bold text-nowrap"><span id="monthlyAmount">300</span> €</div>
                    </div>
                </div>
                <!-- CTA -->
                <div class="d-grid px-3 pb-3">
                    <a href="<?php echo get_app_url("/3rd-pillar-flow") ?>" class="btn btn-primary btn-lg mt-2">
                        <?php _e('Make a III pillar payment', TEXT_DOMAIN); ?>
                    </a>
                </div>
            <?php } ?>
        </form>
    </div>
</div>
