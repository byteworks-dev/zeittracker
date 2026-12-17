import timeGridPlugin from '@fullcalendar/timegrid';
import FullCalendar from '@fullcalendar/react';
import { Head } from '@inertiajs/react';

type CalendarEvent = { title: string; start: string; end: string };

export default function Calendar({ events }: { events: CalendarEvent[] }) {
    return (
        <div className="p-4">
            <Head title="Kalender" />
            <FullCalendar
                plugins={[timeGridPlugin]}
                initialView="timeGridDay"
                headerToolbar={{
                    left: 'prev,next today',
                    center: 'title',
                    right: 'timeGridDay,timeGridWeek',
                }}
                firstDay={1}
                allDaySlot={false}
                nowIndicator
                height="80vh"
                events={events}
            />
        </div>
    );
}
