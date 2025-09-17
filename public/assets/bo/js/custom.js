/* ------------------------------------------------------------------------------
 *
 *  # Custom JS code
 *
 *  Place here all your custom js. Make sure it's loaded after app.js
 *
 * ---------------------------------------------------------------------------- */

const DatatableBasic = (function () {
  //
  // Setup module components
  //

  // Basic Datatable examples
  const _componentDatatableBasic = function () {
    if (!$().DataTable) {
      console.warn("Warning - datatables.min.js is not loaded.");
      return;
    }

    // Setting datatable defaults
    $.extend($.fn.dataTable.defaults, {
      autoWidth: false,
      dom: '<"datatable-header"fl><"datatable-scroll"t><"datatable-footer"ip>',
      language: {
        search:
          '<span class="me-3">Filter:</span> <div class="form-control-feedback form-control-feedback-end flex-fill">_INPUT_<div class="form-control-feedback-icon"><i class="ph-magnifying-glass opacity-50"></i></div></div>',
        searchPlaceholder: "Type to filter...",
        lengthMenu: '<span class="me-3">Show:</span> _MENU_',
        paginate: {
          first: "First",
          last: "Last",
          next: document.dir == "rtl" ? "&larr;" : "&rarr;",
          previous: document.dir == "rtl" ? "&rarr;" : "&larr;",
        },
      },
    });

    // Basic datatable
    $(".datatable-master2").dataTable({
      columnDefs: [
        {
          orderable: false,
          targets: [2],
        },
      ],
    });

    $(".datatable-master3").dataTable({
      columnDefs: [
        {
          orderable: false,
          targets: [3],
        },
      ],
    });

    $(".datatable-master4").dataTable({
      columnDefs: [
        {
          orderable: false,
          targets: [4],
        },
      ],
    });

    $(".datatable-master5").dataTable({
      columnDefs: [
        {
          orderable: false,
          targets: [5],
        },
      ],
    });

    $(".datatable-master6").dataTable({
      columnDefs: [
        {
          orderable: false,
          targets: [6],
        },
      ],
    });

    $(".datatable-master7").dataTable({
      columnDefs: [
        {
          orderable: false,
          targets: [7],
        },
      ],
    });

    $(".datatable-pasar").dataTable({
      columnDefs: [
        {
          orderable: false,
          width: 100,
          targets: [6],
        },
      ],
    });

    $(".datatable-pedagang").dataTable({
      columnDefs: [
        {
          orderable: false,
          width: 100,
          targets: [8],
        },
      ],
    });

    $(".datatable-tagihanpedagang").dataTable({
      columnDefs: [
        {
          orderable: false,
          targets: [7],
        },
      ],
    });

    $(".datatable-tagihanpasar").dataTable({
      columnDefs: [
        {
          orderable: false,
          width: 100,
          targets: [5],
        },
      ],
    });

    $(".datatable-tagihanhari").dataTable({
      columnDefs: [
        {
          orderable: false,
          width: 100,
          targets: [7],
        },
      ],
    });

    $(".datatable-penerimaanpasar").dataTable({
      columnDefs: [
        {
          orderable: false,
          width: 100,
          targets: [4],
        },
      ],
    });

    $(".datatable-penerimaandetail").dataTable({
      columnDefs: [
        {
          orderable: false,
          width: 100,
          targets: [9],
        },
      ],
    });

    $(".datatable-piutangpedagang").dataTable({
      columnDefs: [
        {
          orderable: false,
          width: 100,
          targets: [6],
        },
      ],
    });

    /*
		$('.datatable-piutangpedagangdata').DataTable({
            columnDefs: [
                {
                    orderable: false,
                    className: 'select-checkbox',
                    targets: 0,
					checkboxes: {
						selectRow: true
					}
                },
            ],
			fixedColumns: {
				start: 2
			},
            select: {
                style: 'multi',
                //selector: 'td:first-child'
            },
            order: [[1, 'asc']]
        });
		*/

    $(".datatable-piutangtanggal").dataTable({
      columnDefs: [
        {
          orderable: false,
          width: 100,
          targets: [4],
        },
      ],
    });

    $(".datatable-piutangdetail").dataTable({
      columnDefs: [
        {
          orderable: false,
          width: 100,
          targets: [7],
        },
      ],
    });

    // Resize scrollable table when sidebar width changes
    $(".sidebar-control").on("click", function () {
      table.columns.adjust().draw();
    });
  };

  //
  // Return objects assigned to module
  //

  return {
    init: function () {
      _componentDatatableBasic();
    },
  };
})();

var FormLayouts = (function () {
  //
  // Setup module components
  //

  // Select2
  var _componentSelect2 = function () {
    if (!$().select2) {
      console.warn("Warning - select2.min.js is not loaded.");
      return;
    }

    // Basic example
    $(".form-control-select2").select2();

    //
    // Select with icons
    //

    // Format icon
    function iconFormat(icon) {
      var originalOption = icon.element;
      if (!icon.id) {
        return icon.text;
      }
      var $icon =
        '<i class="' + $(icon.element).data("icon") + '"></i>' + icon.text;

      return $icon;
    }

    // Initialize with options
    $(".form-control-select2-icons").select2({
      templateResult: iconFormat,
      minimumResultsForSearch: Infinity,
      templateSelection: iconFormat,
      escapeMarkup: function (m) {
        return m;
      },
    });
  };

  //
  // Return objects assigned to module
  //

  return {
    init: function () {
      _componentSelect2();
    },
  };
})();

var DateTimePickers = (function () {
  //
  // Setup module components
  //

  // Daterange picker
  const _componentDaterange = function () {
    if (!$().daterangepicker) {
      console.warn("Warning - daterangepicker.js is not loaded.");
      return;
    }

    // Basic initialization
    $(".daterange-basic").daterangepicker({
      parentEl: ".content-inner",
    });

    // Display week numbers
    $(".daterange-weeknumbers").daterangepicker({
      parentEl: ".content-inner",
      showWeekNumbers: true,
    });

    $(".daterange-single").daterangepicker({
      parentEl: ".content-inner",
      singleDatePicker: true,
      locale: {
        format: "YYYY-MM-DD",
      },
    });

    // Display date format
    $(".daterange-ranges span").html(
      moment().subtract(29, "days").format("MMMM D, YYYY") +
        " &nbsp; - &nbsp; " +
        moment().format("MMMM D, YYYY")
    );
  };

  // Date picker
  const _componentDatepicker = function () {
    if (typeof Datepicker == "undefined") {
      console.warn("Warning - datepicker.min.js is not loaded.");
      return;
    }

    // Basic example
    const dpBasicElement = document.querySelector(".datepicker-basic");
    if (dpBasicElement) {
      const dpBasic = new Datepicker(dpBasicElement, {
        container: ".content-inner",
        buttonClass: "btn",
        prevArrow: document.dir == "rtl" ? "&rarr;" : "&larr;",
        nextArrow: document.dir == "rtl" ? "&larr;" : "&rarr;",
      });
    }

    // Hide on selection
    const dpAutoHideElement = document.querySelector(".datepicker-autohide");
    if (dpAutoHideElement) {
      const dpAutoHide = new Datepicker(dpAutoHideElement, {
        container: ".content-inner",
        buttonClass: "btn",
        prevArrow: document.dir == "rtl" ? "&rarr;" : "&larr;",
        nextArrow: document.dir == "rtl" ? "&larr;" : "&rarr;",
        autohide: true,
      });
    }

    // Date range
    const dpRangeElement = document.querySelector(".datepicker-range");
    if (dpRangeElement) {
      const dpRange = new DateRangePicker(dpRangeElement, {
        container: ".content-inner",
        buttonClass: "btn",
        prevArrow: document.dir == "rtl" ? "&rarr;" : "&larr;",
        nextArrow: document.dir == "rtl" ? "&larr;" : "&rarr;",
        format: "yyyy-mm-dd",
      });
    }
  };

  //
  // Return objects assigned to module
  //

  return {
    init: function () {
      _componentDaterange();
      _componentDatepicker();
    },
  };
})();

const FileUpload = (function () {
  //
  // Setup module components
  //

  // Bootstrap file upload
  const _componentFileUpload = function () {
    if (!$().fileinput) {
      console.warn("Warning - fileinput.min.js is not loaded.");
      return;
    }

    //
    // Define variables
    //

    // Buttons inside zoom modal
    const previewZoomButtonClasses = {
      rotate: "btn btn-light btn-icon btn-sm",
      toggleheader: "btn btn-light btn-icon btn-header-toggle btn-sm",
      fullscreen: "btn btn-light btn-icon btn-sm",
      borderless: "btn btn-light btn-icon btn-sm",
      close: "btn btn-light btn-icon btn-sm",
    };

    // Icons inside zoom modal classes
    const previewZoomButtonIcons = {
      prev:
        document.dir == "rtl"
          ? '<i class="ph-arrow-right"></i>'
          : '<i class="ph-arrow-left"></i>',
      next:
        document.dir == "rtl"
          ? '<i class="ph-arrow-left"></i>'
          : '<i class="ph-arrow-right"></i>',
      rotate: '<i class="ph-arrow-clockwise"></i>',
      toggleheader: '<i class="ph-arrows-down-up"></i>',
      fullscreen: '<i class="ph-corners-out"></i>',
      borderless: '<i class="ph-frame-corners"></i>',
      close: '<i class="ph-x"></i>',
    };

    // File actions
    const fileActionSettings = {
      zoomClass: "",
      zoomIcon: '<i class="ph-magnifying-glass-plus"></i>',
      dragClass: "p-2",
      dragIcon: '<i class="ph-dots-six"></i>',
      removeClass: "",
      removeErrorClass: "text-danger",
      removeIcon: '<i class="ph-trash"></i>',
      indicatorNew: '<i class="ph-file-plus text-success"></i>',
      indicatorSuccess: '<i class="ph-check file-icon-large text-success"></i>',
      indicatorError: '<i class="ph-x text-danger"></i>',
      indicatorLoading: '<i class="ph-spinner spinner text-muted"></i>',
    };

    //
    // Basic example
    //

    $(".file-input").fileinput({
      browseLabel: "Browse",
      browseIcon: '<i class="ph-file-plus me-2"></i>',
      uploadIcon: '<i class="ph-file-arrow-up me-2"></i>',
      removeIcon: '<i class="ph-x fs-base me-2"></i>',
      layoutTemplates: {
        icon: '<i class="ph-check"></i>',
      },
      uploadClass: "btn btn-light",
      removeClass: "btn btn-light",
      initialCaption: "No file selected",
      previewZoomButtonClasses: previewZoomButtonClasses,
      previewZoomButtonIcons: previewZoomButtonIcons,
      fileActionSettings: fileActionSettings,
    });
  };

  //
  // Return objects assigned to module
  //

  return {
    init: function () {
      _componentFileUpload();
    },
  };
})();

const Gallery = (function () {
  //
  // Setup module components
  //

  // Lightbox
  const _componentLightbox = function () {
    if (typeof GLightbox == "undefined") {
      console.warn("Warning - glightbox.min.js is not loaded.");
      return;
    }

    // Image lightbox
    const lightbox = GLightbox({
      selector: '[data-bs-popup="lightbox"]',
      loop: true,
      svg: {
        next:
          document.dir == "rtl"
            ? '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 477.175 477.175" xml:space="preserve"><g><path d="M145.188,238.575l215.5-215.5c5.3-5.3,5.3-13.8,0-19.1s-13.8-5.3-19.1,0l-225.1,225.1c-5.3,5.3-5.3,13.8,0,19.1l225.1,225c2.6,2.6,6.1,4,9.5,4s6.9-1.3,9.5-4c5.3-5.3,5.3-13.8,0-19.1L145.188,238.575z"/></g></svg>'
            : '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 477.175 477.175" xml:space="preserve"> <g><path d="M360.731,229.075l-225.1-225.1c-5.3-5.3-13.8-5.3-19.1,0s-5.3,13.8,0,19.1l215.5,215.5l-215.5,215.5c-5.3,5.3-5.3,13.8,0,19.1c2.6,2.6,6.1,4,9.5,4c3.4,0,6.9-1.3,9.5-4l225.1-225.1C365.931,242.875,365.931,234.275,360.731,229.075z"/></g></svg>',
        prev:
          document.dir == "rtl"
            ? '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 477.175 477.175" xml:space="preserve"><g><path d="M360.731,229.075l-225.1-225.1c-5.3-5.3-13.8-5.3-19.1,0s-5.3,13.8,0,19.1l215.5,215.5l-215.5,215.5c-5.3,5.3-5.3,13.8,0,19.1c2.6,2.6,6.1,4,9.5,4c3.4,0,6.9-1.3,9.5-4l225.1-225.1C365.931,242.875,365.931,234.275,360.731,229.075z"/></g></svg>'
            : '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 477.175 477.175" xml:space="preserve"><g><path d="M145.188,238.575l215.5-215.5c5.3-5.3,5.3-13.8,0-19.1s-13.8-5.3-19.1,0l-225.1,225.1c-5.3,5.3-5.3,13.8,0,19.1l225.1,225c2.6,2.6,6.1,4,9.5,4s6.9-1.3,9.5-4c5.3-5.3,5.3-13.8,0-19.1L145.188,238.575z"/></g></svg>',
      },
    });
  };

  //
  // Return objects assigned to module
  //

  return {
    init: function () {
      _componentLightbox();
    },
  };
})();

// Initialize module
// ------------------------------

document.addEventListener("DOMContentLoaded", function () {
  DatatableBasic.init();
  FormLayouts.init();
  DateTimePickers.init();
  FileUpload.init();
  Gallery.init();
});
