const fields = [
    ['nome', 'Nome fictício'],
    ['estilo', 'Estilo'],
    ['local', 'Local do corpo'],
    ['tamanho', 'Tamanho aproximado'],
    ['ideia', 'Ideia'],
];

export function formatBookingPreview(data) {
    const values = fields.map(([name, label]) => {
        const value = data.get(name);
        return { name, label, value: typeof value === 'string' ? value.trim() : '' };
    });
    const missing = values.find(({ value }) => !value);

    if (missing) {
        return { invalidField: missing.name, text: '' };
    }

    return {
        invalidField: null,
        text: values.map(({ label, value }) => `${label}: ${value}`).join('\n'),
    };
}
