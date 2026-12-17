import { Head, router, useForm } from '@inertiajs/react';
import { FormEvent } from 'react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';

type Task = { id: number; title: string };

export default function Tasks({ tasks }: { tasks: Task[] }) {
    const form = useForm({ title: '' });

    function submit(e: FormEvent) {
        e.preventDefault();
        form.post('/tasks', { onSuccess: () => form.reset() });
    }

    return (
        <div className="max-w-xl space-y-4 p-4">
            <Head title="Aufgaben" />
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
