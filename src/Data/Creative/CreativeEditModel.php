<?php
declare(strict_types=1);

namespace BeelineOrd\Data\Creative;

/**
 * This class is auto-generated with klkvsk/dto-generator
 * Do not modify it, any changes might be overwritten!
 *
 * @see project://src/Data/dto.schema.php
 *
 * @link https://github.com/klkvsk/dto-generator
 * @link https://packagist.org/klkvsk/dto-generator
 */
class CreativeEditModel implements \JsonSerializable
{
    protected CreativeType $type;
    protected CreativeForm $form;
    protected string $description;
    protected bool $isSocial;
    protected bool $isNative;

    /** @var array<CreativeUrl> $urls */
    protected array $urls;

    /** @var ?array<KktuCode> $kktuCode */
    protected ?array $kktuCode;
    protected ?string $targetAudienceDescription;
    protected bool $isReadyForErir;

    /** @var array<int> $initialContractIds */
    protected array $initialContractIds;

    public function __construct(
        CreativeType $type,
        CreativeForm $form,
        string $description,
        bool $isSocial,
        bool $isNative,
        bool $isReadyForErir,
        array $urls = [],
        ?array $kktuCode = [],
        ?string $targetAudienceDescription = null,
        array $initialContractIds = []
    ) {
        $this->type = $type;
        $this->form = $form;
        $this->description = $description;
        $this->isSocial = $isSocial;
        $this->isNative = $isNative;
        $urls && (function(CreativeUrl ...$_) {})( ...$urls);
        $this->urls = $urls;
        $kktuCode && (function(KktuCode ...$_) {})( ...$kktuCode);
        $this->kktuCode = $kktuCode;
        $this->targetAudienceDescription = $targetAudienceDescription;
        $this->isReadyForErir = $isReadyForErir;
        $initialContractIds && (function(int ...$_) {})( ...$initialContractIds);
        $this->initialContractIds = $initialContractIds;
    }

    public function getType(): CreativeType
    {
        return $this->type;
    }

    public function getForm(): CreativeForm
    {
        return $this->form;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getIsSocial(): bool
    {
        return $this->isSocial;
    }

    public function getIsNative(): bool
    {
        return $this->isNative;
    }

    /**
     * @return array<CreativeUrl>
     */
    public function getUrls(): array
    {
        return $this->urls;
    }

    /**
     * @return ?array<KktuCode>
     */
    public function getKktuCode(): ?array
    {
        return $this->kktuCode;
    }

    public function getTargetAudienceDescription(): ?string
    {
        return $this->targetAudienceDescription;
    }

    public function getIsReadyForErir(): bool
    {
        return $this->isReadyForErir;
    }

    /**
     * @return array<int>
     */
    public function getInitialContractIds(): array
    {
        return $this->initialContractIds;
    }

    protected static function required(): array
    {
        return ['type', 'form', 'description', 'isSocial', 'isNative', 'urls', 'isReadyForErir', 'initialContractIds'];
    }

    /**
     * @return iterable<int,\Closure>
     */
    protected static function importers(string $key): iterable
    {
        switch ($key) {
            case "type":
                yield fn ($data) => call_user_func([ '\BeelineOrd\Data\Creative\CreativeType', 'from' ], $data);
                break;

            case "form":
                yield fn ($data) => call_user_func([ '\BeelineOrd\Data\Creative\CreativeForm', 'from' ], $data);
                break;

            case "description":
            case "targetAudienceDescription":
                yield \Closure::fromCallable('strval');
                break;

            case "isSocial":
            case "isNative":
            case "isReadyForErir":
                yield \Closure::fromCallable('boolval');
                break;

            case "urls":
                yield fn ($array) => array_map(
                    fn ($data) => call_user_func([ '\BeelineOrd\Data\Creative\CreativeUrl', 'create' ], $data),
                    (array)$array
                );
                break;

            case "kktuCode":
                yield fn ($array) => array_map(
                    fn ($data) => call_user_func([ '\BeelineOrd\Data\Creative\KktuCode', 'create' ], $data),
                    (array)$array
                );
                break;

            case "initialContractIds":
                yield fn ($array) => array_map(
                    \Closure::fromCallable('intval'),
                    (array)$array
                );
                break;
        };
    }

    /**
     * @return static
     */
    public static function create(array $data): self
    {
        // check required
        if ($diff = array_diff(static::required(), array_keys($data))) {
            throw new \InvalidArgumentException("missing keys: " . implode(", ", $diff));
        }

        // import
        $constructorParams = [];
        foreach ($data as $key => $value) {
            foreach (static::importers($key) as $importer) if ($value !== null) {
                $value = call_user_func($importer, $value);
            }
            if (property_exists(static::class, $key)) {
                $constructorParams[$key] = $value;
            }
        }

        // create
        /** @psalm-suppress PossiblyNullArgument */
        return new static(
            $constructorParams["type"],
            $constructorParams["form"],
            $constructorParams["description"],
            $constructorParams["isSocial"],
            $constructorParams["isNative"],
            $constructorParams["isReadyForErir"],
            $constructorParams["urls"],
            $constructorParams["kktuCode"] ?? null,
            $constructorParams["targetAudienceDescription"] ?? null,
            $constructorParams["initialContractIds"]
        );
    }

    public function toArray(): array
    {
        $array = [];
        foreach (get_object_vars($this) as $var => $value) {
            if ($value instanceof \DateTimeInterface) {
                $value = $value->format('Y-m-d\TH:i:sP');
            }
            if (is_object($value) && method_exists($value, 'toArray')) {
                $value = $value->toArray();
            }
            if (class_exists(\UnitEnum::class) && $value instanceof \UnitEnum) {
                $value = $value->value;
            }
            if (is_object($value) && method_exists($value, "__toString")) {
                $value = (string)$value;
            }
            $array[$var] = $value;
        }
        return $array;
    }

    public function jsonSerialize(): array
    {
        $array = [];
        foreach (get_object_vars($this) as $var => $value) {
            if ($value instanceof \DateTimeInterface) {
                $value = $value->format('Y-m-d\TH:i:sP');
            }
            if ($value instanceof \JsonSerializable) {
                $value = $value->jsonSerialize();
            }
            if (class_exists(\UnitEnum::class) && $value instanceof \UnitEnum) {
                $value = $value->value;
            }
            if (is_object($value) && method_exists($value, "__toString")) {
                $value = (string)$value;
            }
            $array[$var] = $value;
        }
        return $array;
    }
}
