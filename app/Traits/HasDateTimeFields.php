<?php

namespace App\Traits;
use DateTime;

/**
 * Trait HasDateTimeFields
 *
 * @package App\Traits
 * @property DateTime created_at
 * @property DateTime updated_at
 * @property DateTime deleted_at
 */
trait HasDateTimeFields
{
	/**
	 * @return DateTime
	 */
	public function getCreatedAt() : DateTime
	{
		return $this->created_at;
	}

	/**
	 * @return DateTime
	 */
	public function getUpdatedAt() : DateTime
	{
		return $this->updated_at;
	}


	/**
	 * @return DateTime
	 */
	public function getDeletedAt() : DateTime
	{
		return $this->deleted_at;
	}

}