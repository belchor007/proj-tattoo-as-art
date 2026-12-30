import { test } from 'node:test';
import assert from 'node:assert/strict';
import { formatBookingPreview } from './booking.js';

function fictitiousData(overrides = {}) {
    return new Map(Object.entries({
        nome: ' Pessoa Exemplo ',
        estilo: 'Fine line',
        local: 'Braço',
        tamanho: 'Pequena',
        ideia: ' Desenho geométrico ',
        ...overrides,
    }));
}

test('formats a local preview from fictional data, trimming whitespace', () => {
    assert.deepEqual(formatBookingPreview(fictitiousData()), {
        invalidField: null,
        text: [
            'Nome fictício: Pessoa Exemplo',
            'Estilo: Fine line',
            'Local do corpo: Braço',
            'Tamanho aproximado: Pequena',
            'Ideia: Desenho geométrico',
        ].join('\n'),
    });
});

test('rejects an empty or whitespace-only required value', () => {
    for (const name of ['nome', 'estilo', 'local', 'tamanho', 'ideia']) {
        assert.deepEqual(formatBookingPreview(fictitiousData({ [name]: '  ' })), {
            invalidField: name,
            text: '',
        });
    }
});

test('handles a missing form field and never adds contact data', () => {
    const data = fictitiousData({ telefone: '00000000000' });
    assert.doesNotMatch(formatBookingPreview(data).text, /Telefone|00000000000/);
    data.delete('ideia');
    assert.equal(formatBookingPreview(data).invalidField, 'ideia');
});
