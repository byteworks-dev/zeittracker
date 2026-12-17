import { Head, router, useForm } from '@inertiajs/react';
import { FormEvent, useEffect, useState } from 'react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';

type Task = { id: number; title: string };

type Run = {
    id: number;
    title: string;
    status: 'running' | 'paused';
    seconds: number;
};

function Clock({ seconds, running }: { seconds: number; running: boolean }) {
    const [extra, setExtra] = useState(0);

    useEffect(() => {
        if (!running) return;
        const from = Date.now();
        const id = setInterval(
            () => setExtra(Math.floor((Date.now() - from) / 1000)),
            1000,
        );
        return () => clearInterval(id);
    }, [running]);

    return (
        <span className="font-mono">
            {new Date((seconds + extra) * 1000).toISOString().slice(11, 19)}
        </span>
    );
}

export default function Tasks({
    tasks,
    openRuns,
}: {
    tasks: Task[];
    openRuns: Run[];
}) {
    const form = useForm({ title: '' });

    function submit(e: FormEvent) {
        e.preventDefault();
        form.post('/tasks', { onSuccess: () => form.reset() });
    }

    return (
        <div className="max-w-xl space-y-4 p-4">
            <Head title="Aufgaben" />
            {openRuns.map((run) => (
                <div
                    key={`${run.id}-${run.status}-${run.seconds}`}
                    className="flex items-center gap-2 rounded border p-3"
                >
                    <span className="flex-1">{run.title}</span>
                    <Clock
                        seconds={run.seconds}
                        running={run.status === 'running'}
                    />
                    <Button
                        onClick={() =>
                            router.patch(
                                `/runs/${run.id}/${run.status === 'running' ? 'pause' : 'resume'}`,
                            )
                        }
                    >
                        {run.status === 'running' ? 'Pause' : 'Weiter'}
                    </Button>
                    <Button
                        variant="outline"
                        onClick={() => router.patch(`/runs/${run.id}/finish`)}
                    >
                        Fertig
                    </Button>
                </div>
            ))}
            <form onSubmit={submit} className="flex gap-2">
                <Input
                    value={form.data.title}
                    onChange={(e) => form.setData('title', e.target.value)}
                    placeholder="Neue Aufgabe"
                />
                <Button disabled={form.processing}>Anlegen</Button>
            </form>
            {form.errors.title && (
                <p className="text-red-600">{form.errors.title}</p>
            )}
            <ul className="space-y-2">
                {tasks.map((task) => (
                    <li
                        key={task.id}
                        className="flex items-center justify-between rounded border p-3"
                    >
                        {task.title}
                        <Button
                            className="ml-auto"
                            onClick={() =>
                                router.post(`/tasks/${task.id}/start`)
                            }
                        >
                            Start
                        </Button>
                        <Button
                            variant="ghost"
                            onClick={() =>
                                router.patch(`/tasks/${task.id}/archive`)
                            }
                        >
                            Archivieren
                        </Button>
                    </li>
                ))}
            </ul>
        </div>
    );
}
