/**
 * Shiva Sadhana — Shraddha Kriya Live Price Calculator (Section G)
 */
(function () {
    'use strict';

    function formatINR(amount) {
        return '₹' + Number(amount || 0).toLocaleString('en-IN');
    }

    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('ss-shraddha-kriya-form');
        if (!form) return;

        var itemsList = document.getElementById('ss-calc-items');
        var totalEl = document.getElementById('ss-calc-total');
        var otherCheckbox = form.querySelector('input[name="services[]"][value="other"]');
        var otherWrap = document.getElementById('ss-other-service-wrap');
        var checkboxes = form.querySelectorAll('input[name="services[]"]');
        var foodRadios = form.querySelectorAll('input[name="food_arrangement"]');

        function toggleOtherInput() {
            if (!otherWrap || !otherCheckbox) return;
            if (otherCheckbox.checked) {
                otherWrap.classList.add('is-visible');
            } else {
                otherWrap.classList.remove('is-visible');
            }
        }

        function updateCalculator() {
            if (!itemsList || !totalEl) return;

            var total = 0;
            var html = '';
            var count = 0;

            checkboxes.forEach(function (cb) {
                if (!cb.checked) return;
                count++;
                var label = cb.getAttribute('data-label') || cb.value;
                var price = parseFloat(cb.getAttribute('data-price') || '0');
                var hasFixedPrice = cb.getAttribute('data-has-price') === '1';

                if (hasFixedPrice && price > 0) {
                    total += price;
                    html += '<li><span>' + label + '</span><strong>' + formatINR(price) + '</strong></li>';
                } else {
                    html += '<li><span>' + label + '</span><span class="ss-muted">Rate on confirmation</span></li>';
                }
            });

            var selectedFood = form.querySelector('input[name="food_arrangement"]:checked');
            if (selectedFood && selectedFood.value !== 'no') {
                var foodLabel = selectedFood.getAttribute('data-label') || selectedFood.value;
                var foodPrice = parseFloat(selectedFood.getAttribute('data-price') || '0');
                if (foodPrice > 0) {
                    total += foodPrice;
                    html += '<li><span>Food: ' + foodLabel + '</span><strong>' + formatINR(foodPrice) + '</strong></li>';
                } else {
                    html += '<li><span>Food: ' + foodLabel + '</span><span class="ss-muted">Rate pending client confirmation</span></li>';
                }
            }

            if (count === 0 && (!selectedFood || selectedFood.value === 'no')) {
                html = '<li class="ss-calc-empty">Select services in Section C to view your estimated total.</li>';
            }

            itemsList.innerHTML = html;
            totalEl.textContent = formatINR(total);
        }

        checkboxes.forEach(function (cb) {
            cb.addEventListener('change', function () {
                toggleOtherInput();
                updateCalculator();
            });
        });

        foodRadios.forEach(function (radio) {
            radio.addEventListener('change', updateCalculator);
        });

        form.addEventListener('ss:formSuccess', function () {
            setTimeout(function () {
                toggleOtherInput();
                updateCalculator();
            }, 50);
        });

        toggleOtherInput();
        updateCalculator();
    });
})();
