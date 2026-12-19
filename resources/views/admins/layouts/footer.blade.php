 <div class="sidenav-overlay"></div>
 <div class="drag-target"></div>

 <button class="btn btn-primary btn-icon scroll-top" type="button"><i data-feather="arrow-up"></i></button>

 <!-- BEGIN: Vendor JS-->
 <script src="{{ asset('backends/app-assets/vendors/js/vendors.min.js') }}"></script>
 <!-- BEGIN Vendor JS-->
 <script src="{{ asset('backends/app-assets/vendors/js/extensions/toastr.min.js') }}"></script>
 <!-- END: Page Vendor JS-->

 <!-- BEGIN: Theme JS-->
 <script src="{{ asset('backends/app-assets/js/core/app-menu.js') }}"></script>
 <script src="{{ asset('backends/app-assets/js/core/app.js') }}"></script>
 <!-- END: Theme JS-->

 <!--BEGIN: Sweet Alert-->
 <script src="{{ asset('backends/app-assets/vendors/js/extensions/sweetalert2.all.min.js') }}"></script>
 <!--END: Sweet Alert-->

 <script src="{{ asset('backends/app-assets/vendors/js/forms/select/select2.full.min.js') }}"></script>
 <script src="{{ asset('backends/app-assets/js/scripts/forms/form-select2.js') }}"></script>

 <div id="admin-page-scripts">
 @stack('js')
 </div>


 <script type="text/javascript">
     $(window).on('load', function() {
         if (feather) {
             feather.replace({
                 width: 14,
                 height: 14
             });
         }
     });


     function initAdminSelect2() {
         $('select:not(.no-select2)').each(function() {
             var $el = $(this);
             if ($el.hasClass('select2-hidden-accessible')) return;
             var $parent = $el.closest('.form-group, .modal-body, .card-body');
             $el.select2({
                 width: '100%',
                 dropdownParent: $parent.length ? $parent : $(document.body)
             });
         });
     }

     $(document).ready(function() {
         toastr.options.closeButton = true;
         toastr.options.timeOut = 1500;
         toastr.options.progressBar = true;
         toastr.options.positionClass = "toast-bottom-right";
         initAdminSelect2();

         @if (session()->has('message'))
             successMessage("{{ session()->get('message') }}");
         @endif
         @if (session()->has('errorMessage'))
             errorMessage("{{ session()->get('errorMessage') }}");
         @endif
         @if (session()->has('warningMessage'))
             warningMessage("{{ session()->get('warningMessage') }}");
         @endif


         if (feather) {
             feather.replace({
                 width: 14,
                 height: 14
             });
         }
         feather.replace();
     });


     $(document).on('select2:open', () => {
         var searchField = document.querySelector('.select2-container--open .select2-search__field');
         if (searchField) {
             searchField.focus({ preventScroll: true });
         }
     });

     $(document).on('submit', 'form#ajax_form', function(e) {
         e.preventDefault();
         var $form = $(this);
         $form.find('span.textdanger, span.ajax-field-error').remove();
         var url = $form.attr('action');
         var method = $form.attr('method');
         if (typeof CKEDITOR !== 'undefined') {
             for (var instanceName in CKEDITOR.instances) {
                 CKEDITOR.instances[instanceName].updateElement();
             }
         }
         var formData = new FormData($form[0]);
         var $submitBtn = $form.find('#save-btn, button[type="submit"]').first();
         if ($submitBtn.length) {
             $submitBtn.prop('disabled', true);
         }
         $.ajax({
             type: method,
             url: url,
             data: formData,
             processData: false,
             contentType: false,
             success: function(responseData) {
                 if (responseData.status == true) {
                     successMessage(responseData.message);
                     if ($form.closest('#common_modal').length) {
                         $('#common_modal').modal('hide');
                     } else {
                         var redirectUrl = responseData.redirect || responseData.redirectUrl || $('.page-header a').first().attr('href');
                         if (redirectUrl && redirectUrl !== '#') {
                             setTimeout(function() {
                                 window.location.href = redirectUrl;
                             }, 600);
                         }
                     }
                 } else if (responseData.status == false) {
                     if (responseData.errorMessage)
                         errorMessage(responseData.errorMessage);
                     if (responseData.warningMessage)
                         warningMessage(responseData.warningMessage);
                 }
             },
             error: function(response) {
                 if (response.responseJSON && response.responseJSON.errors) {
                     $.each(response.responseJSON.errors, function(field_name, error) {
                         $form.find('[name=' + field_name + ']').next('span.ajax-field-error').remove();
                         $form.find('[name=' + field_name + ']').after(
                             '<span class="alert-danger text-danger ajax-field-error">' + error + '</span>');
                         errorMessage(error);
                     });
                 } else if (response.responseJSON && response.responseJSON.errorMessage) {
                     errorMessage(response.responseJSON.errorMessage);
                 } else if (response.responseJSON && response.responseJSON.message) {
                     errorMessage(response.responseJSON.message);
                 } else {
                     errorMessage('An unexpected error occurred. Please try again.');
                 }
             },
             complete: function() {
                 if ($submitBtn.length) {
                     $submitBtn.prop('disabled', false);
                 }
             }
         });
     });

     function successMessage(msg) {
         toastr.success(msg, 'Success');
     }

     function warningMessage(msg) {
         toastr.warning(msg, 'Failture');
     }

     function errorMessage(msg) {
         toastr.error(msg, 'Error');
     }



     function handleAjaxActionResponse(responseData, onSuccess) {
         if (responseData.status == true) {
             successMessage(responseData.message);
             if (typeof onSuccess === 'function') {
                 onSuccess(responseData);
             }
         } else if (responseData.status == false) {
             if (responseData.errorMessage)
                 errorMessage(responseData.errorMessage);
             if (responseData.warningMessage)
                 warningMessage(responseData.warningMessage);
         }
     }

     function updateStatusRowInDom($trigger, requestUrl) {
         var match = requestUrl.match(/[?&]status=(Active|Inactive)/i);
         if (!match) return;

         var newStatus = match[1].charAt(0).toUpperCase() + match[1].slice(1).toLowerCase();
         var nextStatus = (newStatus === 'Active') ? 'Inactive' : 'Active';

         $trigger.attr('href', requestUrl.replace(/([?&]status=)(Active|Inactive)/i, '$1' + nextStatus));

         if (newStatus === 'Active') {
             $trigger.removeClass('btn-success').addClass('btn-secondary');
             $trigger.html('<i data-feather="x"></i>');
         } else {
             $trigger.removeClass('btn-secondary').addClass('btn-success');
             $trigger.html('<i data-feather="check"></i>');
         }

         $trigger.closest('tr').find('td').each(function() {
             var text = $.trim($(this).text());
             if (text === 'Active' || text === 'Inactive') {
                 $(this).text(newStatus);
             }
         });

         if (typeof feather !== 'undefined') {
             feather.replace({ width: 14, height: 14 });
         }
     }

     // ajax request for delete data
     $(document).on('click', 'a.delete', function(e) {
         e.preventDefault();
         var $trigger = $(this);
         var url = $trigger.attr('href');
         Swal.fire({
             title: "Are you sure?",
             text: "You won't be able to revert this!",
             icon: "warning",
             showCancelButton: true,
             confirmButtonText: "Yes, delete it.",
             cancelButtonText: "Cancel",
             customClass: {
                 confirmButton: "btn btn-danger",
                 cancelButton: "btn btn-secondary ml-1"
             },
             buttonsStyling: false
         }).then(function(t) {
             if (t.isConfirmed) {
                 $.ajax({
                     type: 'DELETE',
                     url: url,
                     data: {
                         "_token": "{{ csrf_token() }}"
                     },
                     success: function(responseData) {
                         handleAjaxActionResponse(responseData, function() {
                             var $row = $trigger.closest('tr');
                             if ($row.length) {
                                 $row.fadeOut(200, function() {
                                     $(this).remove();
                                 });
                             }
                         });
                     },
                     error: function() {
                         errorMessage("Something Went Wrong. Please Try Again.");
                     }
                 });
             } else if (t.dismiss === Swal.DismissReason.cancel) {
                 Swal.fire({
                     title: "Cancelled",
                     text: "Your data is safe :)",
                     icon: "info",
                     customClass: { confirmButton: "btn btn-success" },
                     buttonsStyling: false
                 });
             }
         });
     });

     $(document).on('click', 'a.status_change', function(e) {
         e.preventDefault();
         var $trigger = $(this);
         var url = $trigger.attr('href');
         Swal.fire({
             title: "Are you sure?",
             text: "You want to change data status!",
             icon: "warning",
             showCancelButton: true,
             confirmButtonText: "Yes, change status.",
             cancelButtonText: "Cancel",
             customClass: {
                 confirmButton: "btn btn-primary",
                 cancelButton: "btn btn-danger ml-1"
             },
             buttonsStyling: false
         }).then(function(t) {
             if (t.isConfirmed) {
                 $.ajax({
                     type: 'GET',
                     url: url,
                     success: function(responseData) {
                         handleAjaxActionResponse(responseData, function() {
                             updateStatusRowInDom($trigger, url);
                         });
                     },
                     error: function() {
                         errorMessage("Something Went Wrong. Please Try Again.");
                     }
                 });
             } else if (t.dismiss === Swal.DismissReason.cancel) {
                 Swal.fire({
                     title: "Cancelled",
                     text: "No change made in data status.",
                     icon: "info",
                     customClass: { confirmButton: "btn btn-success" },
                     buttonsStyling: false
                 });
             }
         });
     });

     $(document).on('click', '.btn_modal', function(e) {
         e.preventDefault();
         var url = $(this).attr('href');
         $.ajax({
             type: 'GET',
             url: url,
             data: {},
             success: function(response) {
                 $('#common_modal').modal('toggle');
                 $("#common_modal").html('');
                 $("#common_modal").html(response);
             }
         });
     });

     $(document).on('click', '.close-modal', function() {
         $('#common_modal').modal('toggle');
     });

     $(document).on('click', 'a.btn_confirm_data', function(e) {
         e.preventDefault();
         var url = $(this).attr('href');
         Swal.fire({
             title: "Are you sure?",
             text: "You want to Confirm Data!",
             icon: "warning",
             showCancelButton: true,
             confirmButtonText: "Yes, Confirm Data.",
             cancelButtonText: "Cancel",
             customClass: {
                 confirmButton: "btn btn-primary",
                 cancelButton: "btn btn-danger ml-1"
             },
             buttonsStyling: false
         }).then(function(t) {
             if (t.isConfirmed) {
                 $.ajax({
                     type: 'GET',
                     url: url,
                     success: function(responseData) {
                         handleAjaxActionResponse(responseData);
                     },
                     error: function() {
                         errorMessage("Something Went Wrong. Please Try Again.");
                     }
                 });
             } else if (t.dismiss === Swal.DismissReason.cancel) {
                 Swal.fire({
                     title: "Cancelled",
                     text: "No change made in data status.",
                     icon: "info",
                     customClass: { confirmButton: "btn btn-success" },
                     buttonsStyling: false
                 });
             }
         });
     });

     // SPA Navigation: zero full-page reload when moving between admin pages
     (function() {
         var spaAbort = null;
         window.__adminLoadedScripts = window.__adminLoadedScripts || {};
         document.querySelectorAll('script[src]').forEach(function(s) {
             window.__adminLoadedScripts[s.src] = true;
         });

         function destroyPageWidgets() {
             if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances) {
                 for (var key in CKEDITOR.instances) {
                     try { CKEDITOR.instances[key].destroy(true); } catch (e) {}
                 }
             }
             $('select').each(function() {
                 if ($(this).hasClass('select2-hidden-accessible')) {
                     try { $(this).select2('destroy'); } catch (e) {}
                 }
             });
             $('.select2-container--open').remove();
             if ($('#common_modal').hasClass('show')) {
                 $('#common_modal').modal('hide');
             }
         }

         function syncPageStyles(doc) {
             var head = document.head;
             var startMarker = head.querySelector('meta[name="admin-css-start"]');
             var endMarker = head.querySelector('meta[name="admin-css-end"]');
             if (!startMarker || !endMarker) return;

             var cursor = startMarker.nextSibling;
             while (cursor && cursor !== endMarker) {
                 var next = cursor.nextSibling;
                 head.removeChild(cursor);
                 cursor = next;
             }

             var newStart = doc.head.querySelector('meta[name="admin-css-start"]');
             var newEnd = doc.head.querySelector('meta[name="admin-css-end"]');
             if (!newStart || !newEnd) return;

             var newCursor = newStart.nextSibling;
             while (newCursor && newCursor !== newEnd) {
                 var cloned = document.importNode(newCursor, true);
                 head.insertBefore(cloned, endMarker);
                 newCursor = newCursor.nextSibling;
             }
         }

         function syncSidebarActive(doc) {
             var currentItems = document.querySelectorAll('#main-menu-navigation li');
             var nextItems = doc.querySelectorAll('#main-menu-navigation li');
             if (currentItems.length === nextItems.length) {
                 for (var i = 0; i < currentItems.length; i++) {
                     currentItems[i].className = nextItems[i].className;
                     var ul = currentItems[i].querySelector(':scope > ul.menu-content');
                     var nextUl = nextItems[i].querySelector(':scope > ul.menu-content');
                     if (ul && nextUl) {
                         ul.style.display = '';
                     }
                 }
             }
         }

         async function executePageScripts(doc) {
             var container = document.getElementById('admin-page-scripts');
             var nextContainer = doc.getElementById('admin-page-scripts');
             if (!container || !nextContainer) return;

             container.innerHTML = '';
             var scripts = Array.from(nextContainer.querySelectorAll('script'));
             for (var i = 0; i < scripts.length; i++) {
                 var oldScript = scripts[i];
                 if (oldScript.src) {
                     var alreadyLoaded = window.__adminLoadedScripts[oldScript.src] ||
                         (oldScript.src.indexOf('ckeditor') !== -1 && typeof window.CKEDITOR !== 'undefined');
                     if (!alreadyLoaded) {
                         await new Promise(function(resolve) {
                             var s = document.createElement('script');
                             s.src = oldScript.src;
                             s.onload = function() {
                                 window.__adminLoadedScripts[oldScript.src] = true;
                                 resolve();
                             };
                             s.onerror = resolve;
                             container.appendChild(s);
                         });
                     }
                 } else {
                     var inline = document.createElement('script');
                     inline.textContent = oldScript.textContent;
                     container.appendChild(inline);
                 }
             }
         }

         function isSpaEligible(link, event) {
             if (!link || event.defaultPrevented) return false;
             if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return false;

             var href = link.getAttribute('href');
             if (!href || href === '#' || href.indexOf('javascript:') === 0) return false;
             if (link.target === '_blank' || link.hasAttribute('download')) return false;
             if (link.classList.contains('delete') ||
                 link.classList.contains('status_change') ||
                 link.classList.contains('btn_modal') ||
                 link.classList.contains('btn_confirm_data') ||
                 link.classList.contains('menu-toggle') ||
                 link.hasAttribute('data-toggle')) {
                 return false;
             }

             var url;
             try {
                 url = new URL(link.href, window.location.origin);
             } catch (e) {
                 return false;
             }

             if (url.origin !== window.location.origin) return false;
             if (url.pathname.indexOf('/admin/') !== 0) return false;
             if (url.pathname === '/admin/logout') return false;

             return true;
         }

         async function spaNavigate(targetUrl, pushState) {
             if (spaAbort) {
                 spaAbort.abort();
             }
             spaAbort = new AbortController();

             try {
                 var res = await fetch(targetUrl, {
                     method: 'GET',
                     credentials: 'same-origin',
                     signal: spaAbort.signal,
                     headers: { 'X-Requested-With': 'XMLHttpRequest' }
                 });

                 if (res.redirected && res.url.indexOf('/admin/login') !== -1) {
                     window.location.href = res.url;
                     return;
                 }
                 if (!res.ok) {
                     window.location.href = targetUrl;
                     return;
                 }

                 var html = await res.text();
                 var doc = new DOMParser().parseFromString(html, 'text/html');
                 var nextContent = doc.getElementById('admin-content-wrapper');
                 var currentContent = document.getElementById('admin-content-wrapper');
                 if (!nextContent || !currentContent) {
                     window.location.href = targetUrl;
                     return;
                 }

                 destroyPageWidgets();
                 document.title = doc.title;
                 syncPageStyles(doc);

                 var currentNavLeft = document.getElementById('navbar-left-area');
                 var nextNavLeft = doc.getElementById('navbar-left-area');
                 if (currentNavLeft && nextNavLeft) {
                     currentNavLeft.innerHTML = nextNavLeft.innerHTML;
                 }

                 currentContent.innerHTML = nextContent.innerHTML;
                 syncSidebarActive(doc);

                 if (pushState) {
                     window.history.pushState({ spaUrl: targetUrl }, '', targetUrl);
                 }

                 await executePageScripts(doc);

                 initAdminSelect2();
                 if (typeof feather !== 'undefined') {
                     feather.replace({ width: 14, height: 14 });
                 }

                 if (window.innerWidth < 1200 && document.body.classList.contains('menu-open')) {
                     $('.sidenav-overlay').trigger('click');
                 }
                 window.scrollTo(0, 0);
             } catch (err) {
                 if (err && err.name === 'AbortError') return;
                 window.location.href = targetUrl;
             }
         }

         // Capture-phase listener runs before theme handlers (e.g. app-menu.js stopPropagation)
         document.addEventListener('click', function(e) {
             var link = e.target && e.target.closest ? e.target.closest('a[href]') : null;
             if (!isSpaEligible(link, e)) return;
             e.preventDefault();
             spaNavigate(link.href, true);
         }, true);

         $(document).on('submit', 'form.navbar-search-form', function(e) {
             if (e.isDefaultPrevented()) return;
             e.preventDefault();
             var baseAction = $(this).attr('action') || window.location.pathname;
             var url = new URL(baseAction, window.location.origin);
             var params = new URLSearchParams(new FormData(this));
             url.search = params.toString();
             spaNavigate(url.toString(), true);
         });

         window.addEventListener('popstate', function() {
             spaNavigate(window.location.href, false);
         });
     })();
 </script>
