/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   FULLCALENDAR INITIALIZATION CONTROLLER
   Developed with premium UI/UX standards
   calendar-init.js — Configures and renders a FullCalendar interactive
   calendar with event management, drag-and-drop, and modal event creation.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

document.addEventListener('DOMContentLoaded', function() {
    var containerEl = document.getElementById('external-events');
    var calendarEl = document.getElementById('calendar');
    var checkbox = document.getElementById('drop-remove');
    var selectedEvent = null;

    if (!calendarEl || typeof FullCalendar === 'undefined') {
        return;
    }

    // 1. Initialize External Draggable Events
    if (containerEl) {
        new FullCalendar.Draggable(containerEl, {
            itemSelector: '.external-event-item',
            eventData: function(eventEl) {
                return {
                    title: eventEl.getAttribute('data-title'),
                    className: eventEl.getAttribute('data-class')
                };
            }
        });
    }

    // 2. Initialize FullCalendar Engine
    var calendar = new FullCalendar.Calendar(calendarEl, {
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
        },
        initialView: 'dayGridMonth',
        initialDate: '2026-07-01',
        editable: true,
        droppable: true,
        selectable: true,
        events: [
            {
                id: '1',
                title: '7:42p Interview - I',
                start: '2026-07-23T19:42:00',
                className: 'bg-event-lime'
            },
            {
                id: '2',
                title: '3:36p Meeting with M',
                start: '2026-07-24T15:36:00',
                className: 'bg-event-warning'
            },
            {
                id: '3',
                title: '6:22p Phone Scre...',
                start: '2026-07-24T18:22:00',
                className: 'bg-event-forest'
            },
            {
                id: '4',
                title: '3:36p Meeting with Mr. Shreyu',
                start: '2026-07-26',
                end: '2026-07-28',
                className: 'bg-event-mint'
            },
            {
                id: '5',
                title: '5:36p Buy Design Assets',
                start: '2026-07-27T17:36:00',
                className: 'bg-event-primary'
            }
        ],
        drop: function(info) {
            if (checkbox && checkbox.checked) {
                info.draggedEl.parentNode.removeChild(info.draggedEl);
            }
            showToast('Event "' + info.draggedEl.getAttribute('data-title') + '" added to calendar!');
        },
        eventClick: function(info) {
            selectedEvent = info.event;
            var detailTitle = document.getElementById('eventDetailTitle');
            var detailDate = document.getElementById('eventDetailDate');
            if (detailTitle) detailTitle.innerText = selectedEvent.title;
            if (detailDate) detailDate.innerText = selectedEvent.start ? selectedEvent.start.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : '';
            
            var modalEl = document.getElementById('eventDetailModal');
            if (modalEl && typeof bootstrap !== 'undefined') {
                var modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        },
        select: function(info) {
            var startDateInput = document.getElementById('eventStartDate');
            var endDateInput = document.getElementById('eventEndDate');
            if (startDateInput) startDateInput.value = info.startStr;
            if (endDateInput) endDateInput.value = info.endStr;
            
            var modalEl = document.getElementById('createEventModal');
            if (modalEl && typeof bootstrap !== 'undefined') {
                var modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        }
    });

    calendar.render();

    // 3. Form Add Event Handler
    var formAddEvent = document.getElementById('formAddEvent');
    if (formAddEvent) {
        formAddEvent.addEventListener('submit', function(e) {
            e.preventDefault();
            var title = document.getElementById('eventTitle').value;
            var category = document.getElementById('eventCategory').value;
            var startDate = document.getElementById('eventStartDate').value;
            var endDate = document.getElementById('eventEndDate').value;

            if (title && startDate) {
                calendar.addEvent({
                    title: title,
                    start: startDate,
                    end: endDate ? endDate : null,
                    className: category
                });

                var modalEl = document.getElementById('createEventModal');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    var modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                }
                
                formAddEvent.reset();
                showToast('New event "' + title + '" created!');
            }
        });
    }

    // 4. Delete Event Handler
    var btnDeleteEvent = document.getElementById('btnDeleteEvent');
    if (btnDeleteEvent) {
        btnDeleteEvent.addEventListener('click', function() {
            if (selectedEvent) {
                var title = selectedEvent.title;
                selectedEvent.remove();
                selectedEvent = null;

                var modalEl = document.getElementById('eventDetailModal');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    var modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                }

                showToast('Event "' + title + '" deleted!');
            }
        });
    }

    // Toast helper notification
    function showToast(message) {
        var toastEl = document.getElementById('action-toast');
        var toastBody = document.getElementById('toast-body-text');
        if (toastEl && toastBody && typeof bootstrap !== 'undefined') {
            toastBody.innerText = message;
            var toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    }
});
