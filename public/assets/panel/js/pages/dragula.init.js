!function (a) {
    "use strict";
    var t = function () {
        this.$body = a("body")
    };
    t.prototype.init = function () {
        a('[data-plugin="dragula"]').each((function () {
            var t = a(this).data("containers"), n = [];
            console.log(t);
            console.log('- t object -');
            if (t) for (var i = 0; i < t.length; i++) n.push(a("#" + t[i])[0]); else n = [a(this)[0]];
            var r = a(this).data("handleclass");
            console.log(n);
            r ? dragula(n, {
                moves: function (a, t, n, w) {
                    console.log(a)
                    // console.log(t)
                    // console.log(n)
                    // console.log(w)
                    return n.classList.contains(r);
                },
                direction: 'horizontal',
            }) : dragula(n)
        }))
    }, a.Dragula = new t, a.Dragula.Constructor = t
}(window.jQuery), function (a) {
    "use strict";
    window.jQuery.Dragula.init()
}();