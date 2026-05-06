(function (window) {
    function LiteQuery(selector) {
        if (typeof selector === 'function') {
            if (document.readyState !== 'loading') {
                selector();
            } else {
                document.addEventListener('DOMContentLoaded', selector);
            }

            return;
        }

        if (selector instanceof Node || selector === window || selector === document) {
            this.elements = [selector];
        } else if (selector instanceof NodeList || Array.isArray(selector)) {
            this.elements = Array.prototype.slice.call(selector);
        } else {
            this.elements = Array.prototype.slice.call(document.querySelectorAll(selector));
        }
    }

    LiteQuery.prototype.each = function (callback) {
        this.elements.forEach(function (element, index) {
            callback.call(element, index, element);
        });

        return this;
    };

    LiteQuery.prototype.on = function (event, callback) {
        return this.each(function () {
            this.addEventListener(event, function (e) {
                callback.call(this, e);
            });
        });
    };

    LiteQuery.prototype.val = function () {
        return this.elements[0] ? this.elements[0].value : '';
    };

    LiteQuery.prototype.submit = function () {
        return this.each(function () {
            this.submit();
        });
    };

    LiteQuery.prototype.closest = function (selector) {
        return new LiteQuery(this.elements[0] ? this.elements[0].closest(selector) : []);
    };

    LiteQuery.prototype.find = function (selector) {
        return new LiteQuery(this.elements[0] ? this.elements[0].querySelectorAll(selector) : []);
    };

    LiteQuery.prototype.toggle = function (show) {
        return this.each(function () {
            this.style.display = show ? '' : 'none';
        });
    };

    LiteQuery.prototype.slideToggle = function () {
        return this.each(function () {
            this.style.display = this.style.display === 'none' ? '' : 'none';
        });
    };

    window.jQuery = window.$ = function (selector) {
        return new LiteQuery(selector);
    };
}(window));
