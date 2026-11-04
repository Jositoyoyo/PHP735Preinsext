<?php

namespace Backoffice\Application\ReadModel\Recibo;

class CartaConfirmacionMatriculaViewData
{
    /** @var array<string, mixed> */
    private $data;

    public function __construct(array $data)
    {
        foreach ([
            'issuedOn', 'solicitudId', 'studentName', 'courseName', 'courseStart',
            'courseEnd', 'locale', 'salutation',
        ] as $key) {
            if (!isset($data[$key]) || $data[$key] === '') {
                throw new \InvalidArgumentException('Missing letter data: ' . $key);
            }
        }

        if (!in_array($data['locale'], ['es', 'en'], true)) {
            throw new \InvalidArgumentException('Invalid letter locale.');
        }
        if (!in_array($data['salutation'], ['feminine', 'masculine', 'neutral'], true)) {
            throw new \InvalidArgumentException('Invalid letter salutation.');
        }

        $data['hasAccommodation'] = (bool) ($data['hasAccommodation'] ?? false);
        if ($data['hasAccommodation']) {
            foreach (['accommodationType', 'accommodationStart', 'accommodationEnd'] as $key) {
                if (!isset($data[$key]) || $data[$key] === '') {
                    throw new \InvalidArgumentException('Missing letter data: ' . $key);
                }
            }
        }
        $this->data = $data;
    }

    public function get(string $key)
    {
        return $this->data[$key] ?? null;
    }

    public function toArray(): array
    {
        return $this->data;
    }
    
    public function getSolicitudId(): string
    {
        return (string) $this->data['solicitudId'];
    }

}
