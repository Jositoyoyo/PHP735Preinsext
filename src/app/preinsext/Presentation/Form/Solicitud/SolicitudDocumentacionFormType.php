<?php

namespace Preinsext\Presentation\Form\Solicitud;

use Symfony\Component\Form\FormFactoryInterface;
use Base\Shared\Presentation\Form\FormOptionsMapper;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleUimpRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleDocumentacionRepository;
use Preinsext\Infrastructure\Persistence\Oracle\Repository\OracleSolicitudDocumentacionRepository;
use Preinsext\Domain\Entity\Solicitud;
use Base\Shared\Presentation\Form\MyFormType;

class SolicitudDocumentacionFormType extends MyFormType
{
    
    /** @var FormFactoryInterface */
    private $formFactory;
    /** @var OracleUimpRepository */
    private $uimpRepository;
    /** @var OracleDocumentacionRepository */
    private $documentacionRepository;
    /** @var OracleSolicitudDocumentacionRepository */
    private $solicitudDocumentacionRepository;

    public function __construct(FormFactoryInterface $formFactory, OracleUimpRepository $uimpRepository, OracleDocumentacionRepository $documentacionRepository, OracleSolicitudDocumentacionRepository $solicitudDocumentacionRepository)
    {
        $this->formFactory = $formFactory;
        $this->uimpRepository = $uimpRepository;
        $this->documentacionRepository = $documentacionRepository;
        $this->solicitudDocumentacionRepository = $solicitudDocumentacionRepository;
    }

    public function createForm($data = null): void
    {

        if (!$data instanceof Solicitud) 
        {
            throw new \InvalidArgumentException('Data must be an instance of Solicitud');
        }

        $codnum = $data->getCodnum();

        if (!$tipoDocDNI = $this->solicitudDocumentacionRepository->findOneDocumentacionByCodnumAndSolCodnum('doc_dni', $codnum)) 
        {
            $tipoDocDNI = $this->documentacionRepository->findOneDocumentacionByCodalf('doc_dni');
        }

        if (!$tipoDocAut = $this->solicitudDocumentacionRepository->findOneDocumentacionByCodnumAndSolCodnum('doc_autorizacion', $codnum))
        {
            $tipoDocAut = $this->documentacionRepository->findOneDocumentacionByCodalf('doc_autorizacion');
        }

        $this->form = $this->formFactory->create(SolicitudDocumentacionFormFactory::class, $data, [
            'metodosPago' => FormOptionsMapper::map($this->uimpRepository->findAllMetodosPago(), 'codalf', 'descripcion'),
            'tipoDocDNI'  => $tipoDocDNI,
            'tipoDocAut'  => $tipoDocAut,
        ]);
    }
}
