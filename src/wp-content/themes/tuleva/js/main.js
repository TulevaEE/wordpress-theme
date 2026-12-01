/* global LANGCODE */

$(document).ready(function ($) {
    var handleResponsiveSlidesNav = function () {
            var wrapSelector = '.media-box-slider-responsive',
                desktopSliderSelector = '.media-box-slider.hidden-xs',
                mobileSliderSelector = '.media-box-slider.visible-xs',
                unsliderSelector = '.unslider',
                navSelector = '.unslider-nav';

            $(wrapSelector).each(function () {
                if ($(window).width() < 769) {
                    $(this)
                        .find(desktopSliderSelector)
                        .closest(unsliderSelector)
                        .find(navSelector)
                        .hide();
                    $(this)
                        .find(mobileSliderSelector)
                        .closest(unsliderSelector)
                        .find(navSelector)
                        .show();
                } else {
                    $(this)
                        .find(mobileSliderSelector)
                        .closest(unsliderSelector)
                        .find(navSelector)
                        .hide();
                    $(this)
                        .find(desktopSliderSelector)
                        .closest(unsliderSelector)
                        .find(navSelector)
                        .show();
                }
            });
        },
        initHelpBeaconToggle = function () {
            var $beaconToggle = $('.beacon-toggle--help');

            $beaconToggle.on('click', function (ev) {
                ev.preventDefault();
                $(this).toggleClass('beacon-toggle--open btn-danger btn-secondary');
                window.Beacon('toggle');
            });

            $(window).scroll(function () {
                var scrollPosition = $(window).scrollTop(),
                    viewportHeight = $(window).height(),
                    heroHeight = $('.page-container section:first-of-type').height();

                var maxHeight = Math.max(heroHeight, viewportHeight);

                if (scrollPosition > maxHeight && !$('.footer-help-close').hasClass('footer-help-close--open')) {
                    $beaconToggle.addClass('d-block');
                }

                if (scrollPosition < maxHeight && !$beaconToggle.hasClass('beacon-toggle--open')) {
                    $beaconToggle.removeClass('d-block');
                }
            });
        },
        initModal = function (id, target) {
            $(id).animatedModal({
                modalTarget: target,
                color: '#fff',
                animatedIn: 'fadeIn',
                animatedOut: 'fadeOut',
                animationDuration: '.25s'
            });
        },
        initModalEscClose = function () {
            $(document).on('keyup', function (ev) {
                if (ev.keyCode === 27) {
                    $('[class^="close-button-"]').each(function () {
                        $(this).trigger('click');
                    });
                }
            });
        },
        initGenericModals = function () {
            $('[href^="#modal-"]').each(function () {
                var id = $(this).attr('id');

                if (!id) {
                    id = $(this).attr('href').split('#modal-')[1];
                    $(this).attr('id', id);
                }

                initModal('#' + id, $(this).attr('href').substr(1));
            });
        },
        initPostSidebarHandler = function () {
            var $sidebar = $('.widget-area');
            if ($('body').hasClass('single-post') && $sidebar.length > 0) {
                window.onscroll = function () {
                    if (this.scrollY > 2000) {
                        $sidebar.addClass('widget-area--bottom');
                    } else {
                        $sidebar.removeClass('widget-area--bottom');
                    }
                }
            }
        },
        format = function (number) {
            number = Math.floor(number);

            if (typeof LANGCODE === 'undefined') {
                return number;
            }

            if (number < 10000 && number > -10000) {
                return number;
            }

            if (LANGCODE === 'et') {
                number = Math.floor(number).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
            } else if (LANGCODE === 'en') {
                number = Math.floor(number).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            }

            return number;
        },

        getTaxFreeWage = function () {
            return 8400;
        },

        // Currency input handler - allows decimals with comma or period
        handleCurrencyInput = function (input, options) {
            options = options || {};
            var max = options.max;
            var euroRegex = /^\d+([.,]\d{0,2})?$/;
            var $input = $(input);
            var raw = $input.val();

            if (raw === '') {
                return;
            }

            if (!euroRegex.test(raw)) {
                // Remove last character that made it invalid
                $input.val(raw.slice(0, -1));
                return;
            }

            var normalized = raw.replace(',', '.');
            if (normalized !== raw) {
                $input.val(normalized);
            }

            if (max !== undefined) {
                var num = parseFloat(normalized);
                if (!isNaN(num) && num > max) {
                    $input.val(max.toFixed(2));
                }
            }
        },

        parseCurrencyValue = function (val, defaultValue) {
            if (val === '' || val === undefined || val === null) {
                return defaultValue;
            }
            var normalized = String(val).replace(',', '.');
            var num = parseFloat(normalized);
            return isNaN(num) ? defaultValue : num;
        },

        calculateThirdPillarSavings = function () {
            var $calculator = $('.third-pillar-calculator');
            var yearlyWage = parseCurrencyValue($calculator.find('#yearlyWage').val(), null);
            var monthlyWage = parseCurrencyValue($calculator.find('#monthlyWage').val(), 2000);
            var wageAddition = parseCurrencyValue($calculator.find('#wageAddition').val(), 0);
            var wageDeduction = parseCurrencyValue($calculator.find('#wageDeduction').val(), 0);
            var taxReliefs = parseCurrencyValue($calculator.find('#taxReliefs').val(), 0);

            var wage = yearlyWage != null ? yearlyWage : monthlyWage * 12;
            var wageTotal = Math.max(wage - wageDeduction + wageAddition, 0);
            var taxFreeWage = getTaxFreeWage();
            var deductions = wageTotal * 0.036;

            var taxableWage = Math.max(
                wageTotal - taxFreeWage - deductions - taxReliefs, 0);
            var yearlyAmount = Math.min(0.15 * wageTotal, 6000, taxableWage);
            var monthlyAmount = yearlyAmount / 12;
            var incomeTaxRate = 0.22;
            var savingsSum = yearlyAmount * incomeTaxRate;

            $calculator.find('#yearlyAmount').text(format(yearlyAmount));
            $calculator.find('#monthlyAmount').text(format(monthlyAmount))
                .parent().attr('title', monthlyAmount.toFixed(2) + ' €');
            $calculator.find('#savingsSum').text(format(savingsSum));
        },
        initThirdPillarCalculator = function () {
            var $input = $('.third-pillar-calculator input');

            $input.on('input', function () {
                var max = $(this).attr('max') ? parseFloat($(this).attr('max')) : undefined;
                handleCurrencyInput(this, { max: max });
                calculateThirdPillarSavings();
            });

            $input.closest('form').on('submit', function (ev) {
                ev.preventDefault();
                return false;
            });
            calculateThirdPillarSavings();

            // In the hero the income field takes the focus on arrival, as on the II pillar landing pages
            var salary = document.querySelector('.third-pillar-hero #yearlyWage, .third-pillar-hero #monthlyWage');
            if (salary && window.initSalaryArrivalFocus) {
                window.initSalaryArrivalFocus(salary);
            }
        },
        calculateSecondPillarPaymentRate = function () {
            var $calculator = $('.second-pillar-payment-rate-calculator');

            var grossSalary = parseInt($calculator.find('#monthlyWage').val());
            grossSalary = isNaN(grossSalary) ? 2000 : grossSalary;

            // 2, 4 or 6
            var pillarContribution = parseInt($calculator.find('input[name="pillarContribution"]:checked').val());
            var yourSecondPillarContribution = pillarContribution / 100 * grossSalary;

            var incomeTaxRate = 0.22;
            var unemploymentInsurance = 0.016 * grossSalary;
            var taxFreeWage = 700;
            var incomeTax =
                Math.max((grossSalary - unemploymentInsurance - yourSecondPillarContribution - taxFreeWage) * incomeTaxRate, 0);
            var netSalary = grossSalary - unemploymentInsurance - yourSecondPillarContribution - incomeTax;

            // 2026 at 0% contribution rate
            var incomeTax0Percent = Math.max((grossSalary - unemploymentInsurance - taxFreeWage) * incomeTaxRate, 0);

            var monthlyTaxWin = Math.max((incomeTax0Percent - incomeTax), 0);
            var yearlyTaxWin = monthlyTaxWin * 12;

            $calculator.find('#netWage').text(`${format(netSalary)} €`);
            $calculator.find('#monthlyContributionYou').text(`${format(yourSecondPillarContribution)} €`);
            $calculator.find('#yearlyTaxWin').text(`${format(yearlyTaxWin)} €`);
        },
        initSecondPillarPaymentRateCalculator = function () {
            var $input = $('.second-pillar-payment-rate-calculator input');
            $input.on('change', calculateSecondPillarPaymentRate);
            $input.on('keyup', calculateSecondPillarPaymentRate);
            $input.closest('form').on('submit', function (ev) {
                ev.preventDefault();
                return false;
            });
            var $formRange = $('.second-pillar-payment-rate-calculator .form-range');

            $formRange.on('input', function () {
                calculateSecondPillarPaymentRate();
            });
            calculateSecondPillarPaymentRate();
        },
        initPayoutCalculator = function () {
            $('.payout-calculator').each(function () {
                var $calculator = $(this);

                $calculator.find('input').on('change keyup', function () {
                    calculatePayout($calculator);
                });

                $calculator.find('.form-range').on('input', function () {
                    calculatePayout($calculator);
                });

                calculatePayout($calculator);
            });
        },
        calculatePayout = function ($calculator) {
            var portfolioSum = parseInt($calculator.find('.portfolioSum').val());
            portfolioSum = isNaN(portfolioSum) ? 20000 : portfolioSum;

            // Elada jäänud aastad 65-aastastel
            // source: https://www.stat.ee/et/avasta-statistikat/valdkonnad/heaolu/tervis/oodatav-eluiga
            var pensionYears = 19;

            var returnRate = Number($calculator.find('.returnRate').val()) / 100;

            var lumpSumIncomeTax = 0.1;
            var recurringPaymentIncomeTax = pensionYears < 19 ? 0.1 : 0;

            var recurringTotal = 0;
            for (var i = 1; i <= pensionYears; i++) {
                var unitPrice = Math.pow(1 + returnRate, i);
                var withdrawalUnits = portfolioSum / pensionYears;
                var withdrawal = withdrawalUnits * unitPrice * (1 - recurringPaymentIncomeTax);
                recurringTotal += withdrawal;
                if (i === pensionYears) {
                    var recurringMonthlyLastYear = withdrawal / 12;
                }
            }

            var lumpSumTotal = portfolioSum * (1 - lumpSumIncomeTax);
            var lumpSumMonthly = lumpSumTotal / pensionYears / 12;

            if (pensionYears < 1) {
                recurringTotal = lumpSumTotal;
            }

            var recurringMonthlyFirstYear = portfolioSum * (1 - recurringPaymentIncomeTax) / pensionYears / 12;

            $calculator.find('.recurringPayoutSum').text(`${format(Math.round(recurringTotal))} €`);
            $calculator.find('.singlePayoutSum').text(`${format(Math.round(lumpSumTotal))} €`);
            $calculator.find('.recurringPayoutMonthly1').text(format(Math.round(recurringMonthlyFirstYear)));

            if (Math.round(recurringMonthlyFirstYear) !== Math.round(recurringMonthlyLastYear)) {
                $calculator.find('.recurringArrow').removeClass('d-none');
                $calculator.find('.recurringPayoutMonthly2').removeClass('d-none')
                    .text(format(Math.round(recurringMonthlyLastYear)));
            } else {
                $calculator.find('.recurringArrow').addClass('d-none');
                $calculator.find('.recurringPayoutMonthly2').addClass('d-none');
            }

            if (Math.round(recurringMonthlyFirstYear) === Math.round(recurringMonthlyLastYear)) {
                $calculator.find('.receiveMonthlyDec').addClass('d-none');
                $calculator.find('.receiveMonthlyInc').addClass('d-none');
                $calculator.find('.receiveMonthly').removeClass('d-none');
                $calculator.find('.increasingTooltip').addClass('d-none');
                $calculator.find('.decreasingTooltip').addClass('d-none');
            } else if (Math.round(recurringMonthlyFirstYear) < Math.round(recurringMonthlyLastYear)) {
                $calculator.find('.receiveMonthlyDec').addClass('d-none');
                $calculator.find('.receiveMonthlyInc').removeClass('d-none');
                $calculator.find('.receiveMonthly').addClass('d-none');
                $calculator.find('.increasingTooltip').removeClass('d-none');
                $calculator.find('.decreasingTooltip').addClass('d-none');
            } else if (Math.round(recurringMonthlyFirstYear) > Math.round(recurringMonthlyLastYear)) {
                $calculator.find('.receiveMonthlyDec').removeClass('d-none');
                $calculator.find('.receiveMonthlyInc').addClass('d-none');
                $calculator.find('.receiveMonthly').addClass('d-none');
                $calculator.find('.increasingTooltip').addClass('d-none');
                $calculator.find('.decreasingTooltip').removeClass('d-none');
            }

            $calculator.find('.singlePayoutMonthly').text(`${format(Math.round(lumpSumMonthly))} €`);
            $calculator.find('.recurringPayoutTaxRate').text(`${(recurringPaymentIncomeTax * 100).toFixed(0)}%`);
            $calculator.find('.singlePayoutTaxRate').text(`${(lumpSumIncomeTax * 100).toFixed(0)}%`);
        },
        initAllFormRangeSliders = function () {
            $('.form-range').each(function () {
                var $formRange = $(this);
                var $customTooltip = $formRange.siblings('.custom-tooltip');

                function updateTooltip(value) {
                    var unit = $formRange.data('unit') || '';
                    $customTooltip.text(value + unit);
                }

                function updateTooltipPosition() {
                    var value = Number($formRange.val());
                    var max = Number($formRange.attr('max'));
                    var min = Number($formRange.attr('min'));

                    var percent = (value - min) / (max - min);
                    var rangeWidth = $formRange.outerWidth();
                    var newX = percent * rangeWidth - rangeWidth / 2;

                    var thumbRadius = 40 / 2; // 2.5rem = 40px
                    var fractionFromCentre = (percent - 0.5) * 2;
                    var adjustment = fractionFromCentre * -thumbRadius;

                    $customTooltip.css('transform', 'translate(' + (newX + adjustment) + 'px, 0)');
                }

                $(window).on('resize pageshow', function () {
                    var value = $formRange.val();
                    updateTooltip(value);
                    updateTooltipPosition();
                });

                $formRange.on('input', function () {
                    var value = $(this).val();
                    updateTooltip(value);
                    updateTooltipPosition();
                });
            });
        },
        initAccordion = function () {
            $('.accordion-parent').on('show.bs.collapse', function (ev) {
                var $target = $(ev.target);
                $($target).addClass('active');

                var $toggle = $('[data-target="#' + $target.attr('id') + '"], [href="#' + $target.attr('id') + '"]');
                $($toggle).closest('.toggle-parent').addClass('active').siblings().removeClass('active');
            });

            $('.accordion-parent').on('hide.bs.collapse', function (ev) {
                var $target = $(ev.target);
                $($target).removeClass('active');

                var $toggle = $('[data-target="#' + $target.attr('id') + '"], [href="#' + $target.attr('id') + '"]');
                $($toggle).closest('.toggle-parent').removeClass('active');
            });

            $('.accordion-parent').on('shown.bs.collapse', function () {
                this.scrollIntoView();
            });

            $('.accordion-parent [data-bs-toggle="collapse"]').click(function () {
                var target = $(this).attr('data-target');
                var $target = $(target);
                var $parent = $($target.attr('data-parent'));

                $parent.find('.collapse.show').collapse('hide');
            });

            const hash = window.location.hash.substring(1);

            if (hash) {
                const targetElement = document.querySelector(`.toggle-parent a[href="#${hash}"]`);

                if (targetElement) {
                    targetElement.scrollIntoView({ block: 'start' });

                    targetElement.click();
                }

                const qaToggle = document.querySelector(`#${hash} > a.qa__question[data-bs-toggle="collapse"]`);

                if (qaToggle) {
                    const collapsedWrapper = qaToggle.closest('.qa__question-wrapper--collapsed');
                    if (collapsedWrapper) {
                        const block = collapsedWrapper.closest('.qa-block');
                        if (block) {
                            block.querySelectorAll('.qa__question-wrapper--collapsable')
                                .forEach(el => el.classList.remove('qa__question-wrapper--collapsed'));
                            const expandLink = block.querySelector('.qa-block__expand');
                            if (expandLink) {
                                expandLink.classList.add('more');
                                expandLink.textContent = expandLink.dataset.closeText;
                            }
                        }
                    }
                    qaToggle.click();
                    setTimeout(() => {
                        qaToggle.scrollIntoView({ block: 'start' });
                    }, 200);
                }
            }
        },
        initCountdownTimer = function () {
            var datetimeElement = document.querySelector('.countdown-timer');

            if (!datetimeElement) {
                return;
            }

            var targetDatetime = datetimeElement.getAttribute('data-datetime');

            if (!targetDatetime) {
                return;
            }

            var targetDate = new Date(targetDatetime);
            var hoursElement = datetimeElement.querySelector('.countdown-timer__hours');
            var minutesElement = datetimeElement.querySelector('.countdown-timer__minutes');
            var secondsElement = datetimeElement.querySelector('.countdown-timer__seconds');

            function updateClock() {
                var time = getTimeRemaining(targetDate);

                hoursElement.innerText = time.hours.toString().padStart(2, "0");
                minutesElement.innerText = time.minutes.toString().padStart(2, "0");
                secondsElement.innerText = time.seconds.toString().padStart(2, "0");

                if (time.total > 0) {
                    var delay = 1000 - (new Date() % 1000);
                    setTimeout(updateClock, delay);
                }
            }

            updateClock();
        },
        initHighContrast = function () {
            // synced with onboarding-client
            const COOKIE_NAME = 'high-contrast';
            const COOKIE_DOMAIN = location.hostname === 'localhost' ? 'localhost' : '.tuleva.ee';
            const $contrastToggles = $('.high-contrast-toggle > .form-check-input');
            const contrastSyncBroadcastChannel = new BroadcastChannel(COOKIE_NAME);
            const prefersMoreContrastMediaQuery = window.matchMedia('(prefers-contrast: more)'); // matches is computed when accessed

            const getInitialCookieState = () => {
                return prefersMoreContrastMediaQuery.matches;
            }


            const getSwitchState = () => {
                const match = document.cookie.match(
                    new RegExp('(?:^|;)\\s*' + COOKIE_NAME + '=([^;]*)')
                );

                if (!match) {
                    return null
                }

                return match[1] === 'true'
            }


            const setSwitchState = (switchOn) => {
                const oneDayInSeconds = 60 * 60 * 24;
                const cookieLifetimeInSeconds = oneDayInSeconds * 400;
                // if enabled, set max age to 0 to delete, if not enabled then set it to 400 days
                document.cookie = `${COOKIE_NAME}=${switchOn};max-age=${cookieLifetimeInSeconds};domain=${COOKIE_DOMAIN};path=/`;
            };


            const applyContrastState = () => {
                const switchState = getSwitchState()

                document.documentElement.classList.toggle('high-contrast', switchState);
                $contrastToggles.prop('checked', switchState).attr('aria-checked', switchState);
            };


            $contrastToggles.on('change', () => {
                setSwitchState(!getSwitchState());

                applyContrastState();
                contrastSyncBroadcastChannel.postMessage('');
            });

            contrastSyncBroadcastChannel.onmessage = () => applyContrastState();

            prefersMoreContrastMediaQuery.addEventListener('change', () => {
                setSwitchState(getInitialCookieState())
                applyContrastState();
                contrastSyncBroadcastChannel.postMessage('');
            });

            if (getSwitchState() === null) {
                // no cookie yet
                setSwitchState(getInitialCookieState())
            }
            applyContrastState();
        },
        initBottomScrollPaddingForCookieYes = function () {
            const reserveRoomForShownCookieYesBar = () => {
                const shownBar = document.querySelector('.cky-consent-container:not(.cky-hide)');
                document.documentElement.style.setProperty(
                    '--fixed-bottom-height',
                    shownBar ? `${shownBar.offsetHeight}px` : '0px'
                );
            };

            reserveRoomForShownCookieYesBar();
            document.addEventListener('cookieyes_banner_load', reserveRoomForShownCookieYesBar);
            document.addEventListener('cookieyes_consent_update', reserveRoomForShownCookieYesBar);
            window.addEventListener('resize', reserveRoomForShownCookieYesBar);
        },
        initCountdownTimerFull = function () {
            // Get the countdown end date from the data attribute (dynamically set in PHP)
            var counterElement = document.querySelector('[data-countdown-end]');
            if (!counterElement) return;
            var targetTime = parseInt(counterElement.getAttribute('data-countdown-end'));

            var days = 0, hours = 0, minutes = 0, seconds = 0;
            var daysFirstNumber = document.getElementById('days-first-number');
            var daysLastNumber = document.getElementById('days-last-number');
            var hoursFirstNumber = document.getElementById('hours-first-number');
            var hoursLastNumber = document.getElementById('hours-last-number');
            var minutesFirstNumber = document.getElementById('minutes-first-number');
            var minutesLastNumber = document.getElementById('minutes-last-number');

            // Screen reader elements
            var daysValue = document.getElementById('days-value');
            var hoursValue = document.getElementById('hours-value');
            var minutesValue = document.getElementById('minutes-value');

            if (!daysFirstNumber) {
                return
            }
            var countdownTimer = countdown(targetTime, function (ts) {
                if (ts.end > ts.start) {
                    daysFirstNumber.innerHTML = '0';
                    daysLastNumber.innerHTML = '0';
                    hoursFirstNumber.innerHTML = '0';
                    hoursLastNumber.innerHTML = '0';
                    minutesFirstNumber.innerHTML = '0';
                    minutesLastNumber.innerHTML = '0';
                    // Update screen reader text
                    if (daysValue) daysValue.textContent = '0 days';
                    if (hoursValue) hoursValue.textContent = '0 hours';
                    if (minutesValue) minutesValue.textContent = '0 minutes';
                    window.clearInterval(countdownTimer);
                } else {
                    days = ('0' + ts.days).slice(-2);
                    hours = ('0' + ts.hours).slice(-2);
                    minutes = ('0' + ts.minutes).slice(-2);
                    seconds = ('0' + ts.seconds).slice(-2);
                    daysFirstNumber.innerHTML = days.substring(0, 1);
                    daysLastNumber.innerHTML = days.substring(1, 2);
                    hoursFirstNumber.innerHTML = hours.substring(0, 1);
                    hoursLastNumber.innerHTML = hours.substring(1, 2);
                    minutesFirstNumber.innerHTML = minutes.substring(0, 1);
                    minutesLastNumber.innerHTML = minutes.substring(1, 2);
                    // Update screen reader text
                    if (daysValue) daysValue.textContent = ts.days + ' days';
                    if (hoursValue) hoursValue.textContent = ts.hours + ' hours';
                    if (minutesValue) minutesValue.textContent = ts.minutes + ' minutes';
                }
            }, countdown.DAYS | countdown.HOURS | countdown.MINUTES);
        };

    var setupFunctions = [
        function () {
            initHelpBeaconToggle();
        },
        function () {
            initPostSidebarHandler();
        },
        function () {
            initGenericModals();
        },
        function () {
            initModalEscClose();
        },
        function () {
            initThirdPillarCalculator();
        },
        function () {
            initSecondPillarPaymentRateCalculator();
        },
        function () {
            initPayoutCalculator();
        },
        function () {
            initAllFormRangeSliders();
        },
        function () {
            initAccordion();
        },
        function () {
            initCountdownTimer();
        },
        function () {
            initCountdownTimerFull();
        },
        function () {
            initModal('#founders', 'foundersModal');
        },
        function () {
            initModal('#founders-2', 'foundersModal-2');
        },
        // function () {  initModal('#question-joining-fee', 'questionJoiningFeeModal'); },
        // function () { // initModal('#question-profit', 'questionProfitModal'); },
        function () {
            initModal('#question-vote', 'questionVoteModal');
        },
        function () {
            initModal('#question-rights', 'questionRightsModal');
        },
        function () {
            initHighContrast();
        },
        function () {
            initBottomScrollPaddingForCookieYes();
        },
    ]

    setupFunctions.forEach(function (func) {
        try {
            func()
        } catch (e) {
            console.error(e)
        }
    })

    $('.testimonial-slider').unslider({
        nav: false,
        arrows: true
    });

    $('.media-box-slider').unslider({
        nav: true,
        arrows: false
    });
    handleResponsiveSlidesNav();

    $(window).resize(function () {
        handleResponsiveSlidesNav();
    });

    $('.navbar-nav a').on('click', function () {
        $(this).closest('.navbar').find('.navbar-toggle').addClass('collapsed');
        $(this).closest('.navbar-collapse').removeClass('in');
    });

    function initHeaderMenuKeyboardNav() {
        $('.navbar-nav').on('keydown', '.nav-link, .dropdown-item', function (e) {
            var key = e.key || e.keyCode;
            var $target = $(e.target);
            var $navLinks = $('.navbar-nav > .nav-item > .nav-link');
            var $currentLink;
            if ($target.is('.dropdown-item')) {
                $currentLink = $target.closest('.nav-item.dropdown').children('.nav-link');
            } else {
                $currentLink = $target;
            }
            var idx = $navLinks.index($currentLink);
            if (idx === -1) return;
            var total = $navLinks.length;
            if (key === 'ArrowRight' || key === 39) {
                e.preventDefault();
                $navLinks.eq((idx + 1) % total).focus();
            } else if (key === 'ArrowLeft' || key === 37) {
                e.preventDefault();
                $navLinks.eq((idx - 1 + total) % total).focus();
            }
        });
    }

    initHeaderMenuKeyboardNav();

    // Select all links with hashes
    $('a[href*="#"]')
        // Remove links that don't actually link to anything
        .not('[href="#"]')
        .not('[href="#0"]')
        .not('[href^="#modal-"]')
        .not('[data-bs-toggle="tab"]')
        .not('[data-bs-toggle="collapse"]')
        .not('[href="#carouselControls"]')
        .on('click', function (ev) {
            // Only handle on-page links
            if (
                location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') &&
                location.hostname === this.hostname
            ) {
                var target = $(this.hash);
                target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');

                if (target.length) {
                    // Prevent default scroll behavior
                    ev.preventDefault();

                    target.get(0).scrollIntoView();

                    // Update the URL hash without jumping
                    history.pushState(null, null, this.hash);

                    // Handle focus after scrolling completes
                    setTimeout(function () {
                        target.focus();
                        if (!target.is(":focus")) {
                            target.attr('tabindex', '-1');
                            target.focus();
                        }
                    }, 500);
                }
            }
        });

    $('.popper').popover({
        container: 'body',
        html: true,
        content: function () {
            return $(this).next('.popper-content').html();
        }
    });

    $('[data-bs-toggle="tooltip"]').tooltip();

    $('.qa-block__expand').on('click', function (ev) {
        var currentText = $(this).text(),
            openText = $(this).data('open-text'),
            closeText = $(this).data('close-text');

        ev.preventDefault();

        if (currentText === openText) {
            $(this).closest('.qa-block').find('.qa__question-wrapper').removeClass('qa__question-wrapper--collapsed');
            $(this).toggleClass('more').text(closeText);
        } else {
            $(this).closest('.qa-block').find('.qa__question-wrapper--collapsable').addClass('qa__question-wrapper--collapsed');
            $(this).toggleClass('more').text(openText);
        }
    });

    $('.footer-help').on('click', function (ev) {
        ev.preventDefault();
        window.Beacon('toggle');
        $('.footer-help-close').toggleClass('footer-help-close--open');
        $('.beacon-toggle').removeClass('d-block');
    });

    $('.footer-help-close').on('click', function (ev) {
        ev.preventDefault();
        window.Beacon('toggle');
        $(this).toggleClass('footer-help-close--open');
    });
});

function getTimeRemaining(endtime) {
    var total = Date.parse(endtime) - Date.parse(new Date());
    var total_seconds = Math.floor(total / 1000);
    var hours = Math.floor(total_seconds / 3600);
    var minutes = Math.floor((total_seconds / 60) % 60);
    var seconds = total_seconds % 60;

    return {
        total,
        hours,
        minutes,
        seconds
    };
}
