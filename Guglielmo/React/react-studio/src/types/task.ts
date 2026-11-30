export interface Task {
    id: number;
    testo: string;
    completato: boolean;
    priorita: 'Bassa' | 'Media' | 'Alta';
}