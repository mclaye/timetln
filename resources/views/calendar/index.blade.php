<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendrier - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Google Sans', 'Roboto', Arial, sans-serif;
            background: #ffffff;
            color: #3c4043;
            min-height: 100vh;
        }

       
        .header {
            background: #ffffff;
            border-bottom: 1px solid #dadce0;
            padding: 8px 16px;
            display: flex;
            align-items: center;
            gap: 16px;
            height: 64px;
        }

        .btn-back {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: transparent;
            border: 1px solid #dadce0;
            border-radius: 4px;
            color: #5f6368;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #f8f9fa;
            border-color: #5f6368;
        }

        .btn-back svg {
            width: 18px;
            height: 18px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: 8px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: #1a73e8;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .logo h1 {
            font-size: 22px;
            font-weight: 400;
            color: #3c4043;
        }

        .header-spacer {
            flex: 1;
        }

        .sync-status {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            background: #e8f0fe;
            color: #1967d2;
            border-radius: 16px;
            font-size: 13px;
            font-weight: 500;
        }

        .sync-status svg {
            width: 16px;
            height: 16px;
            animation: rotate 2s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }


        .calendar-container {
            max-width: 100%;
            background: #ffffff;
        }


        .main-layout {
            display: flex;
            height: calc(100vh - 64px);
        }

        .sidebar {
            width: 256px;
            padding: 16px 8px;
            border-right: 1px solid #dadce0;
            overflow-y: auto;
        }

        .btn-create {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            background: #ffffff;
            border: 1px solid #dadce0;
            border-radius: 24px;
            color: #3c4043;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 1px 2px 0 rgba(60,64,67,0.3), 0 1px 3px 1px rgba(60,64,67,0.15);
            margin-bottom: 16px;
        }

        .btn-create:hover {
            box-shadow: 0 1px 3px 0 rgba(60,64,67,0.3), 0 4px 8px 3px rgba(60,64,67,0.15);
            background: #fafafb;
        }

        .mini-calendar {
            padding: 8px;
            font-size: 12px;
            color: #70757a;
        }


        .calendar-content {
            flex: 1;
            padding: 0;
            overflow-y: auto;
            background: #ffffff;
        }

        .calendar-wrapper {
            padding: 0;
            background: #ffffff;
        }

        #calendar {
            min-height: calc(100vh - 64px);
            background: #ffffff;
        }


        .error-message {
            background: #fce8e6;
            border-left: 4px solid #d93025;
            color: #5f6368;
            padding: 12px 16px;
            margin: 16px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
        }


        .fc {
            font-family: 'Google Sans', 'Roboto', Arial, sans-serif !important;
        }

        .fc-theme-standard {
            border: none;
        }

        .fc-theme-standard td,
        .fc-theme-standard th {
            border-color: #dadce0;
        }

        .fc-col-header {
            background: #ffffff;
        }

        .fc-col-header-cell {
            background: #ffffff;
            font-weight: 500;
            color: #70757a;
            padding: 16px 0 8px 0;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.8px;
            border: none;
        }

        .fc-scrollgrid {
            border: none !important;
        }

        .fc-daygrid-day {
            background: #ffffff;
        }

        .fc-daygrid-day-frame {
            padding: 4px;
            min-height: 120px;
        }

        .fc-daygrid-day-number {
            font-size: 12px;
            font-weight: 400;
            color: #3c4043;
            padding: 8px;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 2px;
        }

        .fc-day-today {
            background: #ffffff !important;
        }

        .fc-day-today .fc-daygrid-day-number {
            background: #1a73e8;
            color: #ffffff;
            border-radius: 50%;
            font-weight: 500;
        }

        .fc-day-other .fc-daygrid-day-number {
            color: #80868b;
        }

        .fc-event {
            border: none !important;
            border-left: 3px solid !important;
            background: #e8f0fe !important;
            border-left-color: #1a73e8 !important;
            padding: 2px 4px !important;
            margin: 2px 0 !important;
            font-size: 12px !important;
            font-weight: 400 !important;
            box-shadow: none !important;
            cursor: pointer;
            transition: all 0.1s;
        }

        .fc-event:hover {
            background: #d2e3fc !important;
        }

        .fc-event-title {
            color: #1967d2;
            font-weight: 500;
        }

        .fc-event-time {
            color: #1967d2;
            font-weight: 400;
        }



        .fc-button {
            background: #ffffff !important;
            border: 1px solid #dadce0 !important;
            color: #3c4043 !important;
            font-family: 'Google Sans', 'Roboto', Arial, sans-serif !important;
            font-size: 14px !important;
            font-weight: 500 !important;
            padding: 8px 16px !important;
            border-radius: 4px !important;
            box-shadow: none !important;
            transition: all 0.2s !important;
            text-transform: none !important;
        }

        .fc-button:hover {
            background: #f8f9fa !important;
            border-color: #dadce0 !important;
            box-shadow: 0 1px 2px 0 rgba(60,64,67,0.3), 0 1px 3px 1px rgba(60,64,67,0.15) !important;
        }

        .fc-button-primary:not(:disabled):active,
        .fc-button-primary:not(:disabled).fc-button-active {
            background: #e8f0fe !important;
            color: #1967d2 !important;
            border-color: #1967d2 !important;
        }

        .fc-button:disabled {
            opacity: 0.4 !important;
        }

        .fc-toolbar-title {
            font-size: 22px !important;
            font-weight: 400 !important;
            color: #3c4043 !important;
        }

        .fc-toolbar {
            padding: 16px 24px !important;
        }



        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .header {
                padding: 8px 12px;
            }

            .logo h1 {
                display: none;
            }

            .fc-toolbar {
                padding: 12px !important;
                flex-direction: column;
                gap: 12px;
            }

            .fc-toolbar-chunk {
                width: 100%;
            }

            .fc-button {
                padding: 6px 12px !important;
                font-size: 13px !important;
            }
        }
    </style>
</head>
<body>
    <!-- Header Google Style -->
    <div class="header">
        <a href="{{ url()->previous() }}" class="btn-back">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Retour
        </a>

        <div class="logo">
            <div class="logo-icon">📅</div>
            <h1>Calendrier</h1>
        </div>

        <div class="header-spacer"></div>

        <div class="sync-status">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21.5 2v6h-6M2.5 22v-6h6M2 11.5a10 10 0 0 1 18.8-4.3M22 12.5a10 10 0 0 1-18.8 4.2"/>
            </svg>
            Synchronisé avec Google
        </div>
    </div>

    <!-- Error message -->
    @if(isset($error))
    <div class="error-message">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="15" y1="9" x2="9" y2="15"></line>
            <line x1="9" y1="9" x2="15" y2="15"></line>
        </svg>
        <span>{{ $error }}</span>
    </div>
    @endif

    <!-- Main Layout -->
    <div class="main-layout">
        <!-- Calendar Content -->
        <div class="calendar-content">
            <div class="calendar-wrapper">
                <div id="calendar"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/locales/fr.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'fr',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listMonth'
                },
                buttonText: {
                    today: "Aujourd'hui",
                    month: 'Mois',
                    week: 'Semaine',
                    list: 'Liste'
                },
                height: 'auto',
                firstDay: 1,

                // Charger les événements
                events: {
                    url: '{{ route("calendar.api.events") }}',
                    method: 'GET',
                    failure: function() {
                        alert('Erreur lors du chargement des événements');
                    }
                },

                // Clic sur événement
                eventClick: function(info) {
                    var description = info.event.extendedProps.description || 'Aucune description';

                    var message = '📅 ' + info.event.title + '\n\n' +
                        '🕐 Début: ' + info.event.start.toLocaleString('fr-FR', {
                            weekday: 'long',
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        }) + '\n';

                    if (info.event.end) {
                        message += '🕐 Fin: ' + info.event.end.toLocaleString('fr-FR', {
                            weekday: 'long',
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        }) + '\n';
                    }

                    message += '\n📝 ' + description;

                    alert(message);
                },

                // Tooltip
                eventDidMount: function(info) {
                    info.el.title = info.event.extendedProps.description || info.event.title;
                }
            });

            calendar.render();
        });
    </script>
</body>
</html>
