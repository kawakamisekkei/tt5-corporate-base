/**
 * TT5 Corporate Base
 * Editor block bindings.
 *
 * SPDX-FileCopyrightText: 2026 kawakamisekkei Inc.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */

(function (wp, config) {
  "use strict";

  if (!wp || !wp.blocks || !wp.blocks.registerBlockBindingsSource) {
    return;
  }

  var postsPageTitle =
    config && typeof config.postsPageTitle === "string"
      ? config.postsPageTitle
      : "";

  wp.blocks.registerBlockBindingsSource({
    name: "tt5-corporate-base/posts-page-title",

    getValues: function ({ bindings }) {
      var values = {};

      Object.keys(bindings || {}).forEach(function (attributeName) {
        if ("content" === attributeName && postsPageTitle) {
          values[attributeName] = postsPageTitle;
        }
      });

      return values;
    },

    canUserEditValue: function () {
      return false;
    },
  });
})(window.wp, window.tt5CorporateBaseBindings || {});
