# 1. System Context

## Purpose

Defines how IntegraChat interacts with external actors and systems.

## Primary Actors

* SaaS Tenant (Business Owner)
* Tenant Staff (future phase)
* Customer (WhatsApp end-user)
* AI Service Provider (LLM)
* System Administrator (Platform owner)

## External Systems

* Meta WhatsApp Cloud API
* AI Provider API (HuggingFace / LLM)
* Email Service (optional)
* Database Server (MySQL / MariaDB)
* Cloud Hosting Provider

## System Boundary

IntegraChat is a multi-tenant SaaS platform.

Each tenant:

* Has isolated data
* Connects their own WhatsApp credentials
* Defines their own structured data schema

Platform owner cannot mix tenant data.