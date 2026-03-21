<?php

namespace App\Model;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

class Book
{

    private ?int $id = null;

    private ?string $search = null;

    private ?string $image = null;

    private ?string $sort = null;

    private ?string $city = null;


//    private Author|null $author = null;

    private ?string $author = null;

    private ?string $searchEverywhere= null;



    private Collection|iterable $genres;

    public function __construct()
    {
        $this->genres = new ArrayCollection();
    }


    public function getSearch(): ?string
    {
        return $this->search;
    }

    public function setSearch(string $search): static
    {
        $this->search = $search;

        return $this;
    }

    public function getGenres(): Collection|iterable
    {
        return $this->genres;
    }

    public function setGenres(Collection|iterable $genres): self
    {
        $this->genres = $genres;
        return $this;
    }

    public function getAuthor(): ?string
    {
        return $this->author;
    }

    public function setAuthor(string $author): static
    {
        $this->author = $author;

        return $this;
    }


    public function getSort(): ?string
    {
        return $this->sort;
    }

    public function setSort(?string $sort): static
    {
        $this->sort = $sort;

        return $this;
    }

    public function getSearchEverywhere(): ?string
    {
        return $this->searchEverywhere;
    }

    public function setSearchEverywhere(?string $searchEverywhere): static
    {
        $this->searchEverywhere = $searchEverywhere;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }



}
