document.addEventListener('DOMContentLoaded', function() {

    // Helper function to get element value
    function getValue(id) {
        const element = document.getElementById(id);
        return element ? element.value : '';
    }

    // Helper function to get element float value
    function getFloatValue(id) {
        return parseFloat(getValue(id)) || 0;
    }

    // Helper function to set result
    function setResult(id, message, isError = false) {
        const resultDiv = document.getElementById(id);
        if (resultDiv) {
            resultDiv.innerHTML = `<p>${message}</p>`;
            resultDiv.className = `sc-result notice ${isError ? 'notice-error' : 'notice-success'}`;
            resultDiv.style.display = 'block';
        }
    }

    // SEO ROI Calculator
    const calcSeoRoiBtn = document.getElementById('sc-calculate-seo-roi');
    if (calcSeoRoiBtn) {
        calcSeoRoiBtn.addEventListener('click', function() {
            const investment = getFloatValue('sc-monthly-investment');
            const revenue = getFloatValue('sc-monthly-revenue');
            if (investment > 0) {
                const roi = ((revenue - investment) / investment) * 100;
                setResult('sc-result-seo-roi', `<strong>Your estimated SEO ROI is: ${roi.toFixed(2)}%</strong>`);
            } else {
                setResult('sc-result-seo-roi', 'Monthly Investment must be greater than zero.', true);
            }
        });
    }

    // LTV Calculator
    const calcLtvBtn = document.getElementById('sc-calculate-ltv');
    if (calcLtvBtn) {
        calcLtvBtn.addEventListener('click', function() {
            const avgPurchaseValue = getFloatValue('sc-avg-purchase-value');
            const purchaseFrequency = getFloatValue('sc-purchase-frequency');
            const customerLifespan = getFloatValue('sc-customer-lifespan');
            const ltv = avgPurchaseValue * purchaseFrequency * customerLifespan;
            setResult('sc-result-ltv', `<strong>Your estimated Customer Lifetime Value (LTV) is: ${ltv.toFixed(2)}</strong>`);
        });
    }

    // AOV Calculator
    const calcAovBtn = document.getElementById('sc-calculate-aov');
    if (calcAovBtn) {
        calcAovBtn.addEventListener('click', function() {
            const totalRevenue = getFloatValue('sc-total-revenue-aov');
            const numberOfOrders = getFloatValue('sc-number-of-orders');
            if (numberOfOrders > 0) {
                const aov = totalRevenue / numberOfOrders;
                setResult('sc-result-aov', `<strong>Your Average Order Value (AOV) is: ${aov.toFixed(2)}</strong>`);
            } else {
                setResult('sc-result-aov', 'Number of Orders must be greater than zero.', true);
            }
        });
    }

    // PPC ROI Calculator
    const calcPpcRoiBtn = document.getElementById('sc-calculate-ppc-roi');
    if (calcPpcRoiBtn) {
        calcPpcRoiBtn.addEventListener('click', function() {
            const adSpend = getFloatValue('sc-total-ad-spend');
            const adRevenue = getFloatValue('sc-total-revenue-from-ads');
            if (adSpend > 0) {
                const roi = ((adRevenue - adSpend) / adSpend) * 100;
                setResult('sc-result-ppc-roi', `<strong>Your estimated PPC/Adwords ROI is: ${roi.toFixed(2)}%</strong>`);
            } else {
                setResult('sc-result-ppc-roi', 'Total Ad Spend must be greater than zero.', true);
            }
        });
    }

    // CPA Calculator
    const calcCpaBtn = document.getElementById('sc-calculate-cpa');
    if (calcCpaBtn) {
        calcCpaBtn.addEventListener('click', function() {
            const marketingSpend = getFloatValue('sc-total-marketing-spend');
            const newCustomers = getFloatValue('sc-new-customers');
            if (newCustomers > 0) {
                const cpa = marketingSpend / newCustomers;
                setResult('sc-result-cpa', `<strong>Your Cost Per Acquisition (CPA) is: ${cpa.toFixed(2)}</strong>`);
            } else {
                setResult('sc-result-cpa', 'Number of New Customers Acquired must be greater than zero.', true);
            }
        });
    }

    // Conversion Rate Calculator
    const calcConversionRateBtn = document.getElementById('sc-calculate-conversion-rate');
    if (calcConversionRateBtn) {
        calcConversionRateBtn.addEventListener('click', function() {
            const conversions = getFloatValue('sc-number-of-conversions');
            const visitors = getFloatValue('sc-number-of-visitors');
            if (visitors > 0) {
                const conversionRate = (conversions / visitors) * 100;
                setResult('sc-result-conversion-rate', `<strong>Your Conversion Rate is: ${conversionRate.toFixed(2)}%</strong>`);
            } else {
                setResult('sc-result-conversion-rate', 'Number of Visitors/Impressions must be greater than zero.', true);
            }
        });
    }

    // Words Per Page Calculator
    const calcWordsPerPageBtn = document.getElementById('sc-calculate-words-per-page');
    if (calcWordsPerPageBtn) {
        calcWordsPerPageBtn.addEventListener('click', function() {
            const text = getValue('sc-page-text-words');
            const wordCount = text.trim().split(/\s+/).filter(Boolean).length;
            setResult('sc-result-words-per-page', `<strong>Total words: ${wordCount}</strong>`);
        });
    }

    // Keyword Density Calculator
    const calcKeywordDensityBtn = document.getElementById('sc-calculate-keyword-density');
    if (calcKeywordDensityBtn) {
        calcKeywordDensityBtn.addEventListener('click', function() {
            const keyword = getValue('sc-keyword').toLowerCase();
            const text = getValue('sc-page-text-density').toLowerCase();
            const totalWords = text.trim().split(/\s+/).filter(Boolean).length;

            if (!keyword) {
                setResult('sc-result-keyword-density', 'Please enter a keyword.', true);
                return;
            }
            if (totalWords === 0) {
                setResult('sc-result-keyword-density', 'The text is empty.', true);
                return;
            }

            const keywordCount = text.split(keyword).length - 1;
            const density = (keywordCount / totalWords) * 100;
            setResult('sc-result-keyword-density', `<strong>Keyword Density for "${keyword}" is: ${density.toFixed(2)}%</strong>`);
        });
    }

    // Lorem Ipsum Generator
    const generateLoremIpsumBtn = document.getElementById('sc-generate-lorem-ipsum');
    if (generateLoremIpsumBtn) {
        generateLoremIpsumBtn.addEventListener('click', function() {
            const numParagraphs = getFloatValue('sc-num-paragraphs');
            const loremText = "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.";
            let output = '';
            for (let i = 0; i < numParagraphs; i++) {
                output += `<p>${loremText}</p>`;
            }
            setResult('sc-result-lorem-ipsum', output);
        });
    }

    // Privacy Policy Generator
    const generatePrivacyPolicyBtn = document.getElementById('sc-generate-privacy-policy');
    if (generatePrivacyPolicyBtn) {
        generatePrivacyPolicyBtn.addEventListener('click', function() {
            const companyName = getValue('sc-company-name-privacy');
            const websiteName = getValue('sc-website-name-privacy');
            const websiteUrl = getValue('sc-website-url-privacy');

            const template = `
                <h2>Privacy Policy for ${websiteName}</h2>
                <p>At ${websiteName}, accessible from ${websiteUrl}, one of our main priorities is the privacy of our visitors. This Privacy Policy document contains types of information that is collected and recorded by ${websiteName} and how we use it.</p>
                <p>This Privacy Policy applies only to our online activities and is valid for visitors to our website with regards to the information that they shared and/or collect in ${websiteName}. This policy is not applicable to any information collected offline or via channels other than this website.</p>
                <h3>Consent</h3>
                <p>By using our website, you hereby consent to our Privacy Policy and agree to its terms.</p>
                <p>This policy is generated by ${companyName}.</p>
            `;
            setResult('sc-result-privacy-policy', template);
        });
    }

    // Terms and Conditions Generator
    const generateTermsConditionsBtn = document.getElementById('sc-generate-terms-conditions');
    if (generateTermsConditionsBtn) {
        generateTermsConditionsBtn.addEventListener('click', function() {
            const companyName = getValue('sc-company-name-terms');
            const websiteName = getValue('sc-website-name-terms');
            const websiteUrl = getValue('sc-website-url-terms');

            const template = `
                <h2>Terms and Conditions for ${companyName}</h2>
                <h3>Introduction</h3>
                <p>These Website Standard Terms and Conditions written on this webpage shall manage your use of our website, ${websiteName} accessible at ${websiteUrl}.</p>
                <p>These Terms will be applied fully and affect to your use of this Website. By using this Website, you agreed to accept all terms and conditions written in here. You must not use this Website if you disagree with any of these Website Standard Terms and Conditions.</p>
                <h3>Restrictions</h3>
                <p>You are specifically restricted from all of the following:</p>
                <ul>
                    <li>publishing any Website material in any other media;</li>
                    <li>selling, sublicensing and/or otherwise commercializing any Website material;</li>
                    <li>publicly performing and/or showing any Website material;</li>
                </ul>
                <p>This terms and conditions page was created by ${companyName}.</p>
            `;
            setResult('sc-result-terms-conditions', template);
        });
    }
});
